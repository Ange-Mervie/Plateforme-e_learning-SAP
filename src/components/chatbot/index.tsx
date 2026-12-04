"use client";

import { useState, useRef, useContext, useEffect } from "react";
import { MessageCircle, Send, X, Bot, RotateCcw, Globe } from "lucide-react";
import { LanguageContext, type Lang, fr, en } from "@/context/language-context";

interface ChatMessage {
  id: string;
  sender: "bot" | "user";
  text: string;
  time: string;
}

export default function Chatbot() {
  const ctx = useContext(LanguageContext);
  const lang: Lang = ctx?.lang ?? "fr";
  const setLang = ctx?.setLang;
  const dict = lang === "en" ? en : fr;
  const t = (key: string) => {
    const value = key.split(".").reduce<unknown>((acc, part) => {
      if (acc && typeof acc === "object") {
        return (acc as Record<string, unknown>)[part];
      }
      return undefined;
    }, dict);
    return typeof value === "string" ? value : key;
  };

  const [isOpen, setIsOpen] = useState(false);
  const [input, setInput] = useState("");
  const [isTyping, setIsTyping] = useState(false);
  const [suggestions, setSuggestions] = useState<string[]>([
    t("chatbot.quick1"),
    t("chatbot.quick2"),
    t("chatbot.quick3"),
    t("chatbot.quick4"),
    t("chatbot.quick5"),
  ]);
  const [messages, setMessages] = useState<ChatMessage[]>([
    { id: "1", sender: "bot", text: t("chatbot.welcome"), time: "" },
  ]);
  const idRef = useRef(1);
  const scrollRef = useRef<HTMLDivElement>(null);

  const nextId = () => {
    idRef.current += 1;
    return idRef.current.toString();
  };
  const now = () =>
    new Date().toLocaleTimeString(lang === "fr" ? "fr-FR" : "en-US", {
      hour: "2-digit",
      minute: "2-digit",
    });

  useEffect(() => {
    scrollRef.current?.scrollTo({ top: scrollRef.current.scrollHeight, behavior: "smooth" });
  }, [messages, isTyping]);

  useEffect(() => {
    setSuggestions([
      t("chatbot.quick1"),
      t("chatbot.quick2"),
      t("chatbot.quick3"),
      t("chatbot.quick4"),
      t("chatbot.quick5"),
    ]);
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [lang]);

  const send = async (raw: string) => {
    const text = raw.trim();
    if (!text || isTyping) return;

    const userMsg: ChatMessage = { id: nextId(), sender: "user", text, time: now() };
    const history = messages.map((m) => ({
      role: m.sender === "user" ? ("user" as const) : ("assistant" as const),
      content: m.text,
    }));
    setMessages((prev) => [...prev, userMsg]);
    setInput("");
    setIsTyping(true);

    try {
      const res = await fetch("/api/chatbot", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ message: text, history }),
      });
      const data = (await res.json()) as { reply?: string; suggestions?: string[] };
      const reply = data.reply || (lang === "en" ? "Sorry, an error occurred." : "Désolé, une erreur est survenue.");
      setMessages((prev) => [...prev, { id: nextId(), sender: "bot", text: reply, time: now() }]);
      if (Array.isArray(data.suggestions) && data.suggestions.length > 0) {
        setSuggestions(data.suggestions);
      }
    } catch {
      const reply = lang === "en" ? "Connection error. Please retry." : "Erreur de connexion. Veuillez réessayer.";
      setMessages((prev) => [...prev, { id: nextId(), sender: "bot", text: reply, time: now() }]);
    } finally {
      setIsTyping(false);
    }
  };

  const onSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    void send(input);
  };

  const reset = () => {
    setMessages([{ id: nextId(), sender: "bot", text: t("chatbot.welcome"), time: "" }]);
    setIsTyping(false);
    setInput("");
    setSuggestions([
      t("chatbot.quick1"),
      t("chatbot.quick2"),
      t("chatbot.quick3"),
      t("chatbot.quick4"),
      t("chatbot.quick5"),
    ]);
  };

  return (
    <div className="fixed bottom-6 right-6 z-50 flex flex-col items-end gap-2">
      {isOpen && (
        <div className="flex flex-col h-[460px] w-[350px] max-w-[calc(100vw-2rem)] rounded-2xl border border-slate-200 bg-white shadow-2xl overflow-hidden">
          {/* Header */}
          <div className="flex items-center justify-between px-3 py-2.5 bg-slate-800 text-white">
            <div className="flex items-center gap-2">
              <div className="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-700 text-emerald-300">
                <Bot className="h-4 w-4" />
              </div>
              <div>
                <h3 className="text-xs font-bold leading-tight">{t("chatbot.title")}</h3>
                <p className="text-[10px] text-emerald-300">{t("chatbot.subtitle")}</p>
              </div>
            </div>
            <div className="flex items-center gap-1">
              <button
                onClick={() => setLang?.(lang === "fr" ? "en" : "fr")}
                className="rounded-md p-1 text-white/70 hover:bg-white/20 transition-colors"
                aria-label={t("chatbot.langLabel")}
                title={t("chatbot.langLabel")}
              >
                <Globe className="h-4 w-4" />
              </button>
              <button
                onClick={reset}
                className="rounded-md p-1 text-white/70 hover:bg-white/20 transition-colors"
                aria-label={t("chatbot.newConversation")}
                title={t("chatbot.newConversation")}
              >
                <RotateCcw className="h-4 w-4" />
              </button>
              <button
                onClick={() => setIsOpen(false)}
                className="rounded-md p-1 text-white/70 hover:bg-white/20 transition-colors"
                aria-label={t("chatbot.close")}
              >
                <X className="h-4 w-4" />
              </button>
            </div>
          </div>

          {/* Messages */}
          <div ref={scrollRef} className="flex-1 overflow-y-auto p-3 space-y-3 bg-slate-50">
            {messages.map((msg) => (
              <div key={msg.id} className={`flex ${msg.sender === "user" ? "justify-end" : "justify-start"}`}>
                <div
                  className={`max-w-[85%] rounded-xl p-2.5 text-xs leading-relaxed shadow-sm whitespace-pre-wrap ${
                    msg.sender === "user"
                      ? "bg-slate-800 text-white rounded-br-sm"
                      : "bg-white text-slate-700 border border-slate-200 rounded-bl-sm"
                  }`}
                >
                  <p>{msg.text}</p>
                  {msg.time && (
                    <span className={`mt-1 block text-[9px] ${msg.sender === "user" ? "text-slate-300" : "text-slate-400"}`}>
                      {msg.time}
                    </span>
                  )}
                </div>
              </div>
            ))}
            {isTyping && (
              <div className="flex justify-start">
                <div className="rounded-xl rounded-bl-sm border border-slate-200 bg-white px-3 py-2 shadow-sm">
                  <span className="flex gap-1">
                    <span className="h-1.5 w-1.5 rounded-full bg-slate-400 animate-bounce" style={{ animationDelay: "0ms" }} />
                    <span className="h-1.5 w-1.5 rounded-full bg-slate-400 animate-bounce" style={{ animationDelay: "150ms" }} />
                    <span className="h-1.5 w-1.5 rounded-full bg-slate-400 animate-bounce" style={{ animationDelay: "300ms" }} />
                  </span>
                </div>
              </div>
            )}
          </div>

          {/* Quick actions + input */}
          <div className="px-3 py-2 border-t border-slate-100 bg-white">
            <div className="flex flex-col gap-1.5 mb-2 max-h-28 overflow-y-auto">
              {suggestions.map((q, idx) => (
                <button
                  key={idx}
                  onClick={() => void send(q)}
                  className="w-full rounded-md border border-slate-200 bg-slate-50 px-2 py-1.5 text-left text-[11px] text-slate-700 hover:bg-slate-800 hover:text-white transition-colors"
                >
                  {q}
                </button>
              ))}
            </div>

            <form onSubmit={onSubmit} className="flex items-center gap-2">
              <input
                type="text"
                value={input}
                onChange={(e) => setInput(e.target.value)}
                placeholder={t("chatbot.placeholder")}
                className="flex-1 h-9 rounded-md border border-slate-200 bg-white px-2.5 text-[11px] text-slate-800 outline-none focus:ring-2 focus:ring-slate-400"
              />
              <button
                type="submit"
                disabled={!input.trim() || isTyping}
                className="rounded-md bg-slate-800 px-2.5 py-2 text-[11px] text-white font-semibold hover:bg-slate-700 transition-colors disabled:opacity-40"
              >
                <Send className="h-3.5 w-3.5" />
              </button>
            </form>

            <a
              href="/contact"
              className="mt-2 block text-center text-[10px] font-medium text-slate-500 hover:text-slate-800 underline"
            >
              {t("chatbot.handoff")}
            </a>
          </div>
        </div>
      )}

      {/* Floating button */}
      <button
        onClick={() => setIsOpen((prev) => !prev)}
        className="relative h-14 w-14 rounded-full bg-slate-800 text-white flex items-center justify-center shadow-xl hover:bg-slate-700 transition-all focus:outline-none"
        aria-label={t("chatbot.ariaLabel")}
      >
        <MessageCircle className="h-7 w-7" />
      </button>
    </div>
  );
}