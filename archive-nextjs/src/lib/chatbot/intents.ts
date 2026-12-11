import type { Lang } from "./knowledge";

export interface ConversationContext {
  domain?: string;
  level?: string;
  goal?: string;
  courseId?: string;
  preferences: string[];
  asked: string[];
}

export interface IntentResult {
  intent: string;
  reply: string;
  suggestions: string[];
  context: ConversationContext;
}

export interface ChatAction {
  id: string;
  label: string;
  url: string;
}

const WELCOME_TEXT: Record<Lang, string> = {
  fr: "Bonjour et bienvenue sur ELEVATE By IBN ! 😊 Je suis EVA, votre assistante virtuelle. Je suis là pour vous accompagner dans votre découverte des formations SAP, Odoo, de l'intelligence artificielle, de la Data et des technologies professionnelles. Je peux vous conseiller, répondre à vos questions et vous aider à trouver le parcours qui correspond à vos objectifs. Comment puis-je vous aider aujourd'hui ?",
  en: "Hello and welcome to ELEVATE By IBN! 😊 I'm EVA, your virtual assistant. I'm here to support you in discovering SAP, Odoo, AI, Data and professional technologies training. I can advise, answer your questions and help you find the path that matches your goals. How can I help you today?",
};

const GREETING_REPLY: Record<Lang, string> = {
  fr: "Bonjour et bienvenue sur ELEVATE By IBN ! 😊 Je suis EVA, votre assistante virtuelle. Ravi de vous accueillir ! Êtes-vous ici pour découvrir nos formations ou souhaitez-vous obtenir des informations sur SAP et Odoo ?",
  en: "Hello and welcome to ELEVATE By IBN! 😊 I'm EVA, your virtual assistant. Nice to meet you! Are you here to discover our trainings or would you like information about SAP and Odoo?",
};

const THANKS_REPLY: Record<Lang, string> = {
  fr: "Avec plaisir ! 😊 N'hésitez pas si vous avez d'autres questions ou si vous souhaitez approfondir un sujet.",
  en: "You're welcome! 😊 Don't hesitate if you have more questions or would like to go deeper into a topic.",
};

const APOLOGY_REPLY: Record<Lang, string> = {
  fr: "Aucun problème, aucun souci ! 😊 Je suis là pour vous accompagner. Vous pouvez poursuivre, je vous écoute.",
  en: "No problem at all! 😊 I'm here to support you. Please go ahead, I'm listening.",
};

const GOODBYE_REPLY: Record<Lang, string> = {
  fr: "Au revoir et bonne journée ! 😊 N'hésitez pas à revenir quand vous voulez découvrir nos formations ou poser d'autres questions.",
  en: "Goodbye and have a great day! 😊 Feel free to come back anytime you want to discover our trainings or ask more questions.",
};

const PRICING_REPLY: Record<Lang, string> = {
  fr: "Je ne peux pas communiquer de prix : les montants ont été retirés de la plateforme et je ne dois jamais inventer de tarif. Pour toute question tarifaire, contactez l'équipe IBN Group (info@ibngroup.cm · +237 690128588) ou utilisez le formulaire de contact (/contact).",
  en: "I cannot provide prices: amounts have been removed from the platform and I must never invent a price. For any pricing question, contact the IBN Group team (info@ibngroup.cm · +237 690128588) or use the contact form (/contact).",
};

const NEWS_REPLY: Record<Lang, string> = {
  fr: "Pour les actualités SAP et Odoo, je m'appuie sur des sources officielles datées (news.sap.com, sap.com, learning.sap.com, odoo.com/blog, odoo.com/page/release-notes) et je ne présente jamais une fonctionnalité annoncée comme déjà disponible. Vous pouvez consulter les références directement.",
  en: "For SAP and Odoo news, I rely on dated official sources (news.sap.com, sap.com, learning.sap.com, odoo.com/blog, odoo.com/page/release-notes) and never present an announced feature as already available. You can review the references directly.",
};

const EXAM_REPLY: Record<Lang, string> = {
  fr: "Les examens blancs ELEVATE sont gratuits et accessibles depuis la page Certifications. Ils servent à s'entraîner dans les conditions d'un examen ; ils ne sont pas des certifications officielles. Souhaitez-vous être orienté vers le parcours de préparation ?",
  en: "ELEVATE mock exams are free and available from the Certifications page. They are meant for practice under exam conditions and are not official certifications. Would you like to be guided to the preparation path?",
};

const SUPPORT_REPLY: Record<Lang, string> = {
  fr: "Pour toute difficulté technique (connexion, accès aux contenus, SAP GUI Labs), utilisez la messagerie pour contacter un formateur ou le support technique. Vous pouvez aussi écrire à info@ibngroup.cm.",
  en: "For any technical issue (login, content access, SAP GUI Labs), use the messaging system to contact a trainer or technical support. You can also write to info@ibngroup.cm.",
};

const TRAINER_REPLY: Record<Lang, string> = {
  fr: "Les formateurs ELEVATE sont des experts SAP et Odoo. Pour être mis en relation avec un formateur, vous pouvez remplir le formulaire de demande de formation : l'équipe vous recontactera. Vous souhaitez que je vous oriente vers le formulaire ?",
  en: "ELEVATE trainers are SAP and Odoo experts. To be connected with a trainer, you can fill in the training request form: the team will contact you back. Would you like me to guide you to the form?",
};

const COURSE_REPLY: Record<Lang, string> = {
  fr: "Excellente intention ! Nous pouvons construire progressivement votre parcours : fondamentaux, modules, développement, examens blancs et accompagnement. Avant de chercher les formations disponibles, pourriez-vous me dire votre niveau (débutant, intermédiaire, expert) ?",
  en: "Excellent goal! We can build your path progressively: fundamentals, modules, development, mock exams and coaching. Before looking for available trainings, could you tell me your level (beginner, intermediate, expert)?",
};

const FALLBACK_REPLY: Record<Lang, string> = {
  fr: "Je n'ai pas encore cette information dans mon assistant dédié. Je ne vais pas inventer de réponse. Vous pouvez contacter l'équipe IBN Group à info@ibngroup.cm · +237 690128588, ou utiliser le formulaire de contact (/contact).",
  en: "I don't have that information in my assistant yet. I won't invent an answer. You can contact the IBN Group team at info@ibngroup.cm · +237 690128588, or use the contact form (/contact).",
};

const GREETING_KEYWORDS_RE =
  /\b(bonjour|bonsoir|salut|hello|hi|hey|coucou|greetings|good morning|good evening|good afternoon|bonne matin|bonne soir|bonne apres-midi)\b/;
const THANKS_KEYWORDS_RE = /\b(merci|thank you|thanks|thank|thx|gracias)\b/;
const APOLOGY_KEYWORDS_RE =
  /\b(desole|excuse|excuses|peser|my bad|no problem|aucune inquiétude|pas de souci|pas de problem)\b/;
const GOODBYE_KEYWORDS_RE = /\b(bye|au revoir|goodbye|bonne nuit|see you|good night|cya|a bientot|a plus)\b/;
const COURSE_KEYWORDS_RE =
  /\b(apprendre|apprends|apprenez|veut|veux|voulez|aim|interested|curious|curieux|formation|course|learning|devenir|specialisation|specialization|expertise|expert)\b/;

export function normalizeText(raw: string): string {
  return raw
    .toLowerCase()
    .normalize("NFD")
    .replace(/[\u0300-\u036f]/g, "")
    .replace(/\s+/g, " ")
    .trim();
}

const EN_WORDS = new Set([
  "the", "is", "are", "was", "what", "how", "do", "does", "did", "you", "your", "yours",
  "want", "wants", "learn", "learns", "learning", "please", "can", "could", "would", "should",
  "hello", "hi", "hey", "thanks", "thank", "sorry", "help", "yes", "no", "good", "morning",
  "afternoon", "evening", "night", "not", "know", "need", "like", "interested", "interest",
  "training", "course", "courses", "expert", "beginner", "intermediate", "advanced", "level",
  "plan", "path", "paths", "available", "about", "able", "there",
]);

const FR_WORDS = new Set([
  "le", "la", "les", "est", "sont", "je", "tu", "il", "elle", "nous", "vous", "pour", "avec",
  "dans", "une", "des", "du", "un", "et", "ou", "que", "qui", "pas", "plus", "très", "apprendre",
  "apprends", "apprenez", "formation", "comprendre", "connaissance", "souhaite", "souhaitez",
  "voulez", "veut", "veux", "devenir", "besoin", "niveau", "expert", "debutant", "etudiant",
  "professionnel", "cherche", "conseil", "gestion", "comptabilite", "logistique", "bonjour",
  "salut", "merci", "bienvenue", "aide", "question",
]);

export function detectLang(text: string, fallback: Lang = "fr"): Lang {
  const t = normalizeText(text);
  const tokens = t.split(/[^a-z0-9]+/).filter(Boolean);
  const enHits = tokens.filter((tk) => EN_WORDS.has(tk)).length;
  const frHits = tokens.filter((tk) => FR_WORDS.has(tk)).length;
  if (enHits > frHits) return "en";
  if (frHits > enHits) return "fr";
  if (GREETING_KEYWORDS_RE.test(t)) return "fr";
  if (/\b(hello|hi|hey|good|morning|thanks|thank|sorry|please|what|how|want|learn|interested|course|training)\b/.test(t)) {
    return "en";
  }
  return fallback;
}

export type ChatbotIntent =
  | "greeting"
  | "thanks"
  | "apology"
  | "goodbye"
  | "course_interest"
  | "trainer_contact"
  | "exam"
  | "news"
  | "pricing"
  | "support"
  | "unknown";

export function detectIntent(raw: string): ChatbotIntent {
  const text = normalizeText(raw);
  if (GREETING_KEYWORDS_RE.test(text)) return "greeting";
  if (THANKS_KEYWORDS_RE.test(text)) return "thanks";
  if (APOLOGY_KEYWORDS_RE.test(text)) return "apology";
  if (GOODBYE_KEYWORDS_RE.test(text)) return "goodbye";
  if (/\b(prix|price|tarif|co[u]t|combien|promo|réduction|reduction|cost)\b/.test(text)) return "pricing";
  if (/\b(examen blanc|examen|exams|mock|qcm|préparer|preparer|préparation|preparation|évaluation|evaluation|test|quiz)\b/.test(text)) {
    return "exam";
  }
  if (/actualit|news|nouveaut|release|derni|latest|joule|business ai|actualites|nouveautes/i.test(text)) {
    return "news";
  }
  if (/\b(support|problème|probleme|bug|erreur|aide|help|connexion|login|password|mot de passe)\b/.test(text)) {
    return "support";
  }
  if (
    /\b(formateur|formateurs|trainer|trainers|contacter|contacte|contactez|email|mail|appel|phone|appelle|appellez|rejoindre|meet|meeting|rdv|rendez|disponib)\b/.test(
      text
    )
  ) {
    return "trainer_contact";
  }
  if (COURSE_KEYWORDS_RE.test(text)) return "course_interest";
  return "unknown";
}

export function detectDomain(text: string): string | undefined {
  const t = normalizeText(text);
  if (/\bodoo/.test(t)) return "odoo";
  if (
    /\b(sap|abap|fiori|basis|btp|s4|ecc|erp|successfactors|joule|analytics|business ai|comptabilit|logistiques?|achats|stocks|ventes|production|rh|humaines?|financier)\b/.test(
      t
    )
  ) {
    return "sap";
  }
  if (
    /\b(informatique|computer|tech|digital|data|ia|ai|cloud|cyber|dev|developpement|developement|informatiques|technologie|technologies)\b/.test(
      t
    )
  ) {
    return "informatique";
  }
  return undefined;
}

export function detectGoal(text: string): string | undefined {
  const t = normalizeText(text);
  if (/\b(abap|developpement|developer|developpeur|programmation)\b/.test(t)) return "developer";
  if (/\b(consultant|consulting|expert)\b/.test(t)) return "consultant";
  if (/\b(gerer|manage|manageur|entreprise|company|usage|utiliser|utilisation|deploy|deploiement)\b/.test(t)) {
    return "manage";
  }
  if (/\bformation\b/.test(t)) return "learner";
  return undefined;
}

export function detectLevel(text: string): string | undefined {
  const t = normalizeText(text);
  if (/\bexpert|avanc|advanced|expertise\b/.test(t)) return "expert";
  if (/\b(intermediaire|intermediate|intermédiaire|intermediaire)\b/.test(t)) return "intermediate";
  if (/\b(ete?udiant|student|apprenant|apprenti|debutant|beginner|decouverte|connais|connaissez|connaissance)\b/.test(t)) {
    return "beginner";
  }
  return undefined;
}

export function createContext(): ConversationContext {
  return { preferences: [], asked: [] };
}

export function updateContext(current: ConversationContext, text: string): ConversationContext {
  const next: ConversationContext = {
    ...current,
    preferences: [...current.preferences],
    asked: [...current.asked],
  };
  const domain = detectDomain(text);
  if (domain) next.domain = domain;
  const level = detectLevel(text);
  if (level) next.level = level;
  const goal = detectGoal(text);
  if (goal) next.goal = goal;
  return next;
}

export function buildWelcome(lang: Lang): string {
  return WELCOME_TEXT[lang];
}

export function buildIntentReply(
  intent: ChatbotIntent,
  lang: Lang,
  context: ConversationContext,
  suggestions: string[]
): IntentResult {
  switch (intent) {
    case "greeting":
      return { intent, reply: GREETING_REPLY[lang], suggestions, context };
    case "thanks":
      return { intent, reply: THANKS_REPLY[lang], suggestions, context };
    case "apology":
      return { intent, reply: APOLOGY_REPLY[lang], suggestions, context };
    case "goodbye":
      return { intent, reply: GOODBYE_REPLY[lang], suggestions, context };
    case "pricing":
      return { intent, reply: PRICING_REPLY[lang], suggestions, context };
    case "news":
      return { intent, reply: NEWS_REPLY[lang], suggestions, context };
    case "exam":
      return { intent, reply: EXAM_REPLY[lang], suggestions, context };
    case "support":
      return { intent, reply: SUPPORT_REPLY[lang], suggestions, context };
    case "trainer_contact":
      return { intent, reply: TRAINER_REPLY[lang], suggestions, context };
    case "course_interest":
      return { intent, reply: COURSE_REPLY[lang], suggestions, context };
    default:
      return { intent, reply: FALLBACK_REPLY[lang], suggestions, context };
  }
}

export function nextQuestion(context: ConversationContext, lang: Lang, suggestions: string[]): string {
  const step = !context.domain ? 1 : !context.level ? 2 : !context.goal ? 3 : 4;
  if (step === 1) {
    return lang === "en"
      ? "Which domain would you like to explore first: SAP, Odoo, Artificial Intelligence, Data, Cloud or Cybersecurity?"
      : "Quel domaine souhaitez-vous explorer en premier : SAP, Odoo, Intelligence Artificielle, Data, Cloud ou Cybersécurité ?";
  }
  if (step === 2) {
    return lang === "en"
      ? "And what is your current level: complete beginner, some basics, intermediate or expert?"
      : "Quel est votre niveau actuel : débutant complet, quelques bases, intermédiaire ou expert ?";
  }
  if (step === 3) {
    return lang === "en"
      ? "What is your main objective: learning, managing an Odoo/SAP deployment, or becoming a consultant or developer?"
      : "Quel est votre objectif principal : apprendre, gérer un déploiement Odoo/SAP, ou devenir consultant ou développeur ?";
  }
  return suggestions[0] ?? (lang === "en" ? "Which training would you like to explore first?" : "Quelle formation souhaitez-vous explorer en premier ?");
}
