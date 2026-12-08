"use client";

import { useState, useRef, useContext, useEffect, useCallback } from "react";
import { MessageCircle, Send, X, Bot, RotateCcw, Globe, ArrowDown } from "lucide-react";
import { LanguageContext, type Lang, fr, en } from "@/context/language-context";
import { getSuggestions } from "@/lib/chatbot/knowledge";
import { buildWelcome, createContext, updateContext, type ChatAction, type ConversationContext } from "@/lib/chatbot/intents";

interface ChatMessage {
  id: string;
  sender: "bot" | "user";
  text: string;
  time: string;
  actions?: ChatAction[];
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
  const [suggestions, setSuggestions] = useState<string[]>([]);
  const [messages, setMessages] = useState<ChatMessage[]>([]);
  const [actionsByMessage, setActionsByMessage] = useState<Record<string, ChatAction[]>>({});
  const [context, setContext] = useState<ConversationContext>(createContext());
  const [isNearBottom, setIsNearBottom] = useState(true);
  const hasStarted = useRef(false);
  const idRef = useRef(1);
  const scrollRef = useRef<HTMLDivElement>(null);
  const inputRef = useRef<HTMLInputElement>(null);
  const langRef = useRef(lang);

  useEffect(() => {
    langRef.current = lang;
  }, [lang]);

  useEffect(() => {
    if (!isOpen) return;
    setMessages([{ id: "1", sender: "bot", text: buildWelcome(langRef.current), time: "" }]);
    setContext(createContext());
    setActionsByMessage({});
    setSuggestions(getSuggestions(undefined, langRef.current));
    setIsTyping(false);
    setInput("");
    setIsNearBottom(true);
  }, [isOpen]);

  useEffect(() => {
    if (!hasStarted.current) {
      setSuggestions(getSuggestions(undefined, lang));
    }
  }, [lang]);

  const nextId = () => {
    idRef.current += 1;
    return idRef.current.toString();
  };
  const now = () =>
    new Date().toLocaleTimeString(lang === "fr" ? "fr-FR" : "en-US", {
      hour: "2-digit",
      minute: "2-digit",
    });

  const scrollToBottom = useCallback((behavior: ScrollBehavior = "auto") => {
    const el = scrollRef.current;
    if (el) {
      el.scrollTo({ top: el.scrollHeight, behavior });
    }
  }, []);

  const handleScroll = () => {
    const el = scrollRef.current;
    if (!el) return;
    const distance = el.scrollHeight - el.scrollTop - el.clientHeight;
    setIsNearBottom(distance < 80);
  };

  useEffect(() => {
    if (isOpen && isNearBottom) {
      scrollToBottom("smooth");
    }
  }, [messages, isTyping, isOpen, isNearBottom, scrollToBottom]);

  useEffect(() => {
    if (isOpen) {
      inputRef.current?.focus();
    }
  }, [isOpen]);

  const send = async (raw: string) => {
    const text = raw.trim();
    if (!text || isTyping) return;
    hasStarted.current = true;
    setSuggestions([]);

    const userMsg = { id: nextId(), sender: "user" as const, text, time: now() };
    const nextContext = updateContext(context, text);
    setContext(nextContext);
    setMessages((prev) => [...prev, userMsg]);
    setInput("");
    setIsTyping(true);
    setIsNearBottom(true);

    const history = messages.map((m) => ({
      role: m.sender === "user" ? ("user" as const) : ("assistant" as const),
      content: m.text,
    }));

    try {
      const res = await fetch("/api/chatbot", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ message: text, history, context }),
      });
      const data = (await res.json()) as {
        reply?: string;
        suggestions?: string[];
        context?: ConversationContext;
        actions?: ChatAction[];
        lang?: Lang;
      };
      const replyText = data.reply || (lang === "en" ? "Sorry, an error occurred." : "Désolé, une erreur est survenue.");
      const botMsgId = nextId();
      const botMsg = { id: botMsgId, sender: "bot" as const, text: replyText, time: now() };
      setMessages((prev) => [...prev, botMsg]);
      setActionsByMessage((prev) => ({ ...prev, [botMsgId]: Array.isArray(data.actions) ? data.actions : [] }));
      if (data.context) {
        setContext((prev) => ({ ...prev, ...data.context }));
      }
      if (Array.isArray(data.suggestions)) {
        setSuggestions(data.suggestions);
      }
    } catch {
      const reply = lang === "en" ? "Connection error. Please retry." : "Erreur de connexion. Veuillez réessayer.";
      const botMsgId = nextId();
      setMessages((prev) => [...prev, { id: botMsgId, sender: "bot" as const, text: reply, time: now() }]);
      setActionsByMessage((prev) => ({ ...prev, [botMsgId]: [] }));
    } finally {
      setIsTyping(false);
    }
  };

  const onSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    void send(input);
  };

  const reset = () => {
    hasStarted.current = false;
    setMessages([{ id: "1", sender: "bot", text: buildWelcome(langRef.current), time: "" }]);
    setContext(createContext());
    setActionsByMessage({});
    setSuggestions(getSuggestions(undefined, langRef.current));
    setIsTyping(false);
    setInput("");
    setIsNearBottom(true);
  };

  const scrollToLatest = () => {
    setIsNearBottom(true);
    scrollToBottom();
  };
  const showSuggestions = messages.length <= 1;
  const visibleSuggestions = showSuggestions ? suggestions : [];

  return (
    <div className="fixed bottom-6 right-6 z-50 flex flex-col items-end gap-2">
      {isOpen && (
        <div className="relative flex flex-col h-[min(70dvh,540px)] w-[360px] max-w-[calc(100vw-2rem)] rounded-2xl border border-slate-200 bg-white shadow-2xl overflow-hidden">
          <div className="flex items-center justify-between px-3 py-2.5 bg-navy text-white">
            <div className="flex items-center gap-2">
              <div className="flex h-8 w-8 items-center justify-center rounded-lg bg-white/10 text-primary">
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

          <div ref={scrollRef} onScroll={handleScroll} className="flex-1 overflow-y-auto p-3 space-y-3 bg-slate-50">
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
                {msg.sender === "bot" && (actionsByMessage[msg.id] ?? []).length > 0 && (
                  <div className="mt-1.5 flex flex-wrap gap-1.5 justify-start max-w-[90%]">
                    {(actionsByMessage[msg.id] ?? []).map((action) => (
                      <a
                        key={action.id}
                        href={action.url}
                        className="rounded-md bg-slate-800 px-2.5 py-1.5 text-[11px] font-semibold text-white hover:bg-slate-700 transition-colors"
                      >
                        {action.label}
                      </a>
                    ))}
                  </div>
                )}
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

          {isOpen && !isNearBottom && (
            <button
              onClick={scrollToLatest}
              className="absolute bottom-24 right-4 z-10 flex items-center gap-1 rounded-full bg-slate-800 px-2.5 py-1.5 text-[10px] font-semibold text-white shadow-lg hover:bg-slate-700 transition-colors"
            >
              <ArrowDown className="h-3 w-3" />
              {lang === "en" ? "Back to latest message" : "Revenir au dernier message"}
            </button>
          )}

          {isOpen && (
            <div className="px-3 py-2 border-t border-slate-100 bg-white">
              {visibleSuggestions.length > 0 && (
                <div className="grid grid-cols-2 gap-1.5 mb-2">
                  {visibleSuggestions.map((q, idx) => (
                    <button
                      key={idx}
                      onClick={() => void send(q)}
                      className="w-full rounded-md border border-slate-200 bg-slate-50 px-2 py-1.5 text-left text-[11px] text-slate-700 hover:bg-slate-800 hover:text-white transition-colors"
                    >
                      {q}
                    </button>
                  ))}
                </div>
              )}

              <form onSubmit={onSubmit} className="flex items-center gap-2">
                <input
                  ref={inputRef}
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
          )}
        </div>
      )}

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
