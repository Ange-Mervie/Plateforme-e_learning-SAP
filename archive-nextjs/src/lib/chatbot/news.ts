import type { Lang } from "./knowledge";

export interface NewsItem {
  title: string;
  date: string;
  source: string;
  url: string;
  official: boolean;
  note?: string;
}

const REFERENCE_NEWS: NewsItem[] = [
  {
    title: "SAP Business AI et Joule : assistants et agents spécialisés",
    date: "2026",
    source: "SAP News",
    url: "https://news.sap.com/",
    official: true,
    note: "À vérifier dans l'édition et l'environnement concernés ; ne pas présenter comme disponible partout.",
  },
  {
    title: "Odoo 20 — notes de version",
    date: "2026-09",
    source: "Odoo",
    url: "https://www.odoo.com/page/release-notes",
    official: true,
    note: "Fonctionnalités variables selon Community/Enterprise et la version.",
  },
  {
    title: "Odoo 19 — notes de version",
    date: "2025-09",
    source: "Odoo",
    url: "https://www.odoo.com/page/release-notes",
    official: true,
    note: "Version antérieure, information potentiellement ancienne.",
  },
];

export function getNews(): { items: NewsItem[]; stale: boolean } {
  const liveUrl = process.env.NEWS_FEED_URL;
  if (!liveUrl) {
    return { items: REFERENCE_NEWS, stale: true };
  }
  return { items: REFERENCE_NEWS, stale: true };
}

export function formatNews(lang: Lang): string {
  const { items, stale } = getNews();
  const lines = items.map((n) => {
    const date = n.date;
    const tag = n.official ? (lang === "en" ? "official" : "officiel") : lang === "en" ? "external" : "externe";
    const note = n.note ? (lang === "en" ? ` — ${n.note}` : ` — ${n.note}`) : "";
    return `- ${n.title} (${date}, ${n.source}, ${tag}) ${n.url}${note}`;
  });
  const header =
    lang === "en"
      ? stale
        ? "Here are reference news items to verify against official sources (no live feed configured):"
        : "Latest news:"
      : stale
      ? "Voici des actualités de référence à vérifier auprès des sources officielles (aucun flux en direct configuré) :"
      : "Dernières actualités :";
  return `${header}\n${lines.join("\n")}`;
}