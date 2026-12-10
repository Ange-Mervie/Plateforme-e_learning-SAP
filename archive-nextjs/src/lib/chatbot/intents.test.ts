import { describe, expect, it } from "vitest";
import {
  buildIntentReply,
  buildWelcome,
  createContext,
  detectDomain,
  detectIntent,
  detectLang,
  detectLevel,
  nextQuestion,
  updateContext,
} from "./intents";
import type { ConversationContext } from "./intents";

describe("chatbot EVA intents", () => {
  it("recognizes french greetings", () => {
    expect(detectIntent("Bonjour !")).toBe("greeting");
    expect(detectIntent("Bonsoir")).toBe("greeting");
    expect(detectIntent("Salut")).toBe("greeting");
  });

  it("recognizes english greetings", () => {
    expect(detectIntent("Hello!")).toBe("greeting");
    expect(detectIntent("Good morning")).toBe("greeting");
    expect(detectIntent("Good evening")).toBe("greeting");
  });

  it("recognizes thanks and apologies", () => {
    expect(detectIntent("Merci beaucoup")).toBe("thanks");
    expect(detectIntent("Thank you")).toBe("thanks");
    expect(detectIntent("Désolé, ce n'est rien")).toBe("apology");
  });

  it("recognizes course interest intent", () => {
    expect(detectIntent("Je veux devenir développeur SAP ABAP.")).toBe("course_interest");
  });

  it("recognizes news, pricing and trainer intents", () => {
    expect(detectIntent("Quelles sont les dernières actualités sur Odoo ?")).toBe("news");
    expect(detectIntent("Combien coûte une formation ?")).toBe("pricing");
    expect(detectIntent("Je souhaite contacter un formateur")).toBe("trainer_contact");
  });

  it("detects the visitor language", () => {
    expect(detectLang("Bonjour, je veux apprendre SAP")).toBe("fr");
    expect(detectLang("Hello, I want to learn SAP")).toBe("en");
  });

  it("builds the EVA welcome and replies with the assistant persona", () => {
    expect(buildWelcome("fr")).toContain("EVA");
    expect(buildWelcome("en")).toContain("EVA");
    const result = buildIntentReply("greeting", "fr", createContext(), ["SAP"]);
    expect(result.intent).toBe("greeting");
    expect(result.reply).toContain("EVA");
  });

  it("updates the conversation context with domain and level", () => {
    let context: ConversationContext = updateContext(createContext(), "Je ne connais rien à SAP.");
    expect(context.domain).toBe("sap");
    context = updateContext(context, "Je suis débutant.");
    expect(context.level).toBe("beginner");
  });

  it("progresses through the coaching questions", () => {
    let context: ConversationContext = createContext();
    expect(nextQuestion(context, "fr", ["SAP"])).toContain("domaine");
    context = updateContext(context, "SAP");
    expect(nextQuestion(context, "fr", ["SAP"])).toContain("niveau");
    context = updateContext(context, "débutant");
    expect(nextQuestion(context, "fr", ["SAP"])).toContain("objectif");
  });

  it("detects the Odoo domain and beginner level", () => {
    expect(detectDomain("Je veux apprendre Odoo pour gérer mon entreprise")).toBe("odoo");
    expect(detectLevel("Je suis débutant")).toBe("beginner");
  });
});
