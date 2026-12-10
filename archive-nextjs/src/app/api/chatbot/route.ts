import { NextResponse } from "next/server";
import { retrieveKnowledge, entryText, KNOWLEDGE, getSuggestions, type Lang } from "@/lib/chatbot/knowledge";
import { generateReply, type LlmMessage } from "@/lib/chatbot/llm";
import { formatNews } from "@/lib/chatbot/news";
import {
  buildIntentReply,
  createContext,
  detectIntent,
  detectLang,
  normalizeText,
  updateContext,
  type ChatbotIntent,
  type ChatAction,
  type ConversationContext,
} from "@/lib/chatbot/intents";
import { COURSES } from "@/data/courses";

interface ChatRequestBody {
  message?: string;
  history?: LlmMessage[];
  context?: Partial<ConversationContext>;
}

const rateMap = new Map<string, { count: number; first: number }>();
const MAX = 30;
const WINDOW = 60 * 1000;

function resolveCourse(message: string, context: ConversationContext) {
  const t = normalizeText(message);
  const course =
    (context.courseId ? COURSES.find((c) => c.slug === context.courseId) : undefined) ??
    COURSES.find((c) => t.includes(c.module.toLowerCase())) ??
    COURSES.find((c) => t.includes(normalizeText(c.title)));
  return course ?? null;
}

function buildActionsFor(
  intent: ChatbotIntent,
  lang: Lang,
  context: ConversationContext,
  message: string
): ChatAction[] {
  const actions: ChatAction[] = [];
  if (intent === "course_interest" || intent === "unknown") {
    const course = resolveCourse(message, context);
    if (course) {
      actions.push({
        id: "course",
        label: lang === "en" ? "Discover the " + course.module + " training" : "Découvrir la formation " + course.module,
        url: "/formation/" + course.slug,
      });
      return actions;
    }
    if (context.domain) {
      actions.push({
        id: "catalog",
        label: lang === "en" ? "Explore the " + (context.domain === "odoo" ? "Odoo" : "SAP") + " catalog" : "Voir le catalogue " + (context.domain === "odoo" ? "Odoo" : "SAP"),
        url: "/catalogue?track=" + (context.domain === "odoo" ? "odoo" : "sap"),
      });
    }
  }
  if (intent === "trainer_contact") {
    const params = new URLSearchParams();
    if (context.courseId) params.set("formation", context.courseId);
    if (context.domain) params.set("module", context.domain.toUpperCase());
    const query = params.toString();
    actions.push({
      id: "trainer",
      label: lang === "en" ? "Contact a trainer" : "Contacter un formateur",
      url: query ? "/contact?" + query : "/contact",
    });
  }
  if (intent === "exam") {
    actions.push({
      id: "exam",
      label: lang === "en" ? "Start a mock exam" : "Passer un examen blanc",
      url: "/certifications",
    });
  }
  return actions;
}

export async function POST(req: Request) {
  try {
    const ip = req.headers.get("x-forwarded-for")?.split(",")[0]?.trim() || "local";
    const now = Date.now();
    const entry = rateMap.get(ip);
    if (entry && now - entry.first < WINDOW) {
      if (entry.count >= MAX) {
        return NextResponse.json(
          { reply: "Trop de requêtes. Veuillez patienter un instant. / Too many requests. Please wait a moment.", lang: "fr", usedLlm: false, suggestions: [], context: createContext(), actions: [] },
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
      return NextResponse.json({ reply: "Message vide. / Empty message.", lang: "fr", usedLlm: false, suggestions: [], context: createContext(), actions: [] }, { status: 400 });
    }

    const history: LlmMessage[] = Array.isArray(body.history)
      ? body.history
          .filter((m) => m && (m.role === "user" || m.role === "assistant") && typeof m.content === "string")
          .slice(-8)
      : [];

    const lang = detectLang(message);
    const baseContext = createContext();
    const detected = updateContext(baseContext, message);
    const incoming = body.context ?? {};
    const context: ConversationContext = {
      ...baseContext,
      ...incoming,
      domain: incoming.domain ?? detected.domain,
      level: incoming.level ?? detected.level,
      goal: incoming.goal ?? detected.goal,
      courseId: incoming.courseId ?? detected.courseId,
      preferences: incoming.preferences ?? baseContext.preferences,
      asked: incoming.asked ?? baseContext.asked,
    };

    const intent = detectIntent(message);
    let reply: string;
    let suggestions: string[];
    let actions: ChatAction[] = [];
    let usedLlm = false;

    if (intent === "course_interest") {
      const built = buildIntentReply("course_interest", lang, context, getSuggestions("sap-intro", lang));
      reply = built.reply;
      suggestions = built.suggestions;
      actions = buildActionsFor(intent, lang, context, message);
    } else if (
      intent === "greeting" ||
      intent === "thanks" ||
      intent === "apology" ||
      intent === "goodbye" ||
      intent === "pricing" ||
      intent === "news" ||
      intent === "exam" ||
      intent === "support" ||
      intent === "trainer_contact"
    ) {
      const built = buildIntentReply(intent, lang, context, getSuggestions("elevate-presentation", lang));
      reply = built.reply;
      suggestions = built.suggestions;
      actions = buildActionsFor(intent, lang, context, message);
      usedLlm = false;
    } else {
      const pricingIntent = /prix|price|tarif|co[u]t|combien|promo|r[eé]duction/i.test(message);
      const results = pricingIntent
        ? [{ entry: KNOWLEDGE.find((e) => e.id === "prix")!, score: 99 }]
        : retrieveKnowledge(message, lang, 3);

      const contextBlock = results.length
        ? results.map((r) => "[" + r.entry.category + "] " + entryText(r.entry, lang)).join("\n\n")
        : lang === "en"
        ? "No matching knowledge entry."
        : "Aucune entrée de connaissance correspondante.";

      const wantsNews = /actualit|news|nouveaut|derni[eè]re|release/i.test(message);
      const newsBlock = wantsNews ? formatNews(lang) : "";

      const llm = await generateReply([...history, { role: "user", content: message }], contextBlock + (newsBlock ? "\n\n" + newsBlock : ""), lang);
      usedLlm = llm.usedLlm && !!llm.reply;
      if (llm.usedLlm && llm.reply) {
        reply = llm.reply;
      } else if (wantsNews) {
        reply = newsBlock;
      } else if (results.length > 0) {
        reply = entryText(results[0].entry, lang);
        if (results[0].entry.links?.length) {
          const links = results[0].entry.links
            .map((l) => l.label + " : " + (l.url.startsWith("http") ? l.url : "(page " + l.url + ")"))
            .join(" · ");
          reply = reply + "\n\n" + links;
        }
      } else {
        reply =
          lang === "en"
            ? "I don't have that information in my knowledge base. I won't invent an answer. You can contact the IBN Group team at info@ibngroup.cm · +237 690128588, or use the contact form (/contact)."
            : "Je n'ai pas cette information dans ma base de connaissances et je ne vais pas inventer de réponse. Vous pouvez contacter l'équipe IBN Group à info@ibngroup.cm · +237 690128588, ou utiliser le formulaire de contact (/contact).";
      }

      suggestions = getSuggestions(results[0]?.entry.id, lang);
      actions = buildActionsFor("course_interest", lang, context, message);
    }

    return NextResponse.json({ reply, lang, usedLlm, suggestions, context, actions });
  } catch {
    return NextResponse.json(
      { reply: "Erreur serveur. Réessayez. / Server error. Please retry.", lang: "fr", usedLlm: false, suggestions: [], context: createContext(), actions: [] },
      { status: 500 }
    );
  }
}
