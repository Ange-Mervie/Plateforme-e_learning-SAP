import { NextResponse } from "next/server";
import { retrieveKnowledge, entryText, KNOWLEDGE, getSuggestions, type Lang } from "@/lib/chatbot/knowledge";
import { generateReply, type LlmMessage } from "@/lib/chatbot/llm";
import { formatNews } from "@/lib/chatbot/news";

interface ChatRequestBody {
  message?: string;
  history?: LlmMessage[];
}

const rateMap = new Map<string, { count: number; first: number }>();
const MAX = 30;
const WINDOW = 60 * 1000;

function detectLang(text: string): Lang {
  const en = /\b(the|is|are|what|how|do|you|want|learn|price|news|hello|help|please|can)\b/i;
  const fr = /\b(le|la|les|est|sont|quoi|comment|vous|voulez|apprendre|prix|actualités|bonjour|aide|s'il|peux)\b/i;
  const enScore = (text.match(en) || []).length;
  const frScore = (text.match(fr) || []).length;
  return enScore > frScore ? "en" : "fr";
}

export async function POST(req: Request) {
  try {
    const ip = req.headers.get("x-forwarded-for")?.split(",")[0]?.trim() || "local";
    const now = Date.now();
    const entry = rateMap.get(ip);
    if (entry && now - entry.first < WINDOW) {
      if (entry.count >= MAX) {
        return NextResponse.json(
          { reply: "Trop de requêtes. Veuillez patienter un instant. / Too many requests. Please wait a moment." },
          { status: 429 }
        );
      }
      entry.count++;
    } else {
      rateMap.set(ip, { count: 1, first: now });
    }

    const body = (await req.json()) as ChatRequestBody;
    const message = (body.message || "").toString().trim().slice(0, 1000);
    if (!message) {
      return NextResponse.json({ reply: "Message vide. / Empty message." }, { status: 400 });
    }

    const history: LlmMessage[] = Array.isArray(body.history)
      ? body.history
          .filter((m) => m && (m.role === "user" || m.role === "assistant") && typeof m.content === "string")
          .slice(-8)
      : [];

    const lang = detectLang(message);
    const pricingIntent = /prix|price|tarif|co[uû]t|combien|promo|r[eé]duction/i.test(message);
    const results = pricingIntent
      ? [{ entry: KNOWLEDGE.find((e) => e.id === "prix")!, score: 99 }]
      : retrieveKnowledge(message, lang, 3);

    const context = results.length
      ? results.map((r) => `[${r.entry.category}] ${entryText(r.entry, lang)}`).join("\n\n")
      : lang === "en"
      ? "No matching knowledge entry."
      : "Aucune entrée de connaissance correspondante.";

    const wantsNews = /actualit|news|nouveaut|derni[eè]re|release/i.test(message);
    const newsBlock = wantsNews ? formatNews(lang) : "";

    const llm = await generateReply([...history, { role: "user", content: message }], context + (newsBlock ? "\n\n" + newsBlock : ""), lang);

    const suggestions = getSuggestions(results[0]?.entry.id, lang);

    if (llm.usedLlm && llm.reply) {
      return NextResponse.json({ reply: llm.reply, lang, usedLlm: true, suggestions });
    }

    // Fallback base de connaissances
    let reply: string;
    if (wantsNews) {
      reply = newsBlock;
    } else if (results.length > 0) {
      reply = entryText(results[0].entry, lang);
      if (results[0].entry.links?.length) {
        const links = results[0].entry.links
          .map((l) => `${l.label} : ${l.url.startsWith("http") ? l.url : `(page ${l.url})`}`)
          .join(" · ");
        reply += `\n\n${links}`;
      }
    } else {
      reply =
        lang === "en"
          ? "I don't have that information in my knowledge base. I won't invent an answer. You can contact the IBN Group team at info@ibngroup.cm · +237 690128588, or use the contact form (/contact)."
          : "Je n'ai pas cette information dans ma base de connaissances et je ne vais pas inventer de réponse. Vous pouvez contacter l'équipe IBN Group à info@ibngroup.cm · +237 690128588, ou utiliser le formulaire de contact (/contact).";
    }

    return NextResponse.json({ reply, lang, usedLlm: false, suggestions });
  } catch {
    return NextResponse.json(
      { reply: "Erreur serveur. Réessayez. / Server error. Please retry." },
      { status: 500 }
    );
  }
}