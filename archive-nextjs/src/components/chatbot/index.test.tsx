// @vitest-environment jsdom

import { cleanup, fireEvent, render, screen, waitFor } from "@testing-library/react";
import { afterEach, beforeEach, describe, expect, it, vi } from "vitest";
import Chatbot from "./index";
import { LanguageProvider } from "@/context/language-context";

const fetchMock = vi.fn();

function renderChatbot() {
  return render(
    <LanguageProvider>
      <Chatbot />
    </LanguageProvider>
  );
}

describe("Chatbot EVA UI", () => {
  beforeEach(() => {
    vi.restoreAllMocks();
    fetchMock.mockReset();
    fetchMock.mockResolvedValue(
      new Response(JSON.stringify({ reply: "Bonjour !", suggestions: [] }), { status: 200 })
    );
    vi.spyOn(globalThis, "fetch").mockImplementation(fetchMock as unknown as typeof fetch);
    Element.prototype.scrollTo = vi.fn() as unknown as typeof Element.prototype.scrollTo;
  });

  afterEach(() => {
    cleanup();
  });

  it("opens with the welcome message and quick suggestions", async () => {
    renderChatbot();
    fireEvent.click(screen.getByRole("button", { name: /assistant/i }));
    expect(await screen.findByText("Je veux apprendre SAP.")).toBeTruthy();
    expect(screen.getByText("Je veux apprendre Odoo.")).toBeTruthy();
  });

  it("hides the suggestions and sends the selected one", async () => {
    renderChatbot();
    fireEvent.click(screen.getByRole("button", { name: /assistant/i }));
    const firstSuggestion = await screen.findByText("Je veux apprendre SAP.");
    fireEvent.click(firstSuggestion);

    await waitFor(() => {
      expect(fetchMock).toHaveBeenCalledTimes(1);
    });
    await waitFor(() => {
      expect(screen.queryByText("Je veux apprendre Odoo.")).toBeNull();
    });
  });

  it("shows the error fallback when the API fails", async () => {
    fetchMock.mockRejectedValue(new Error("network down"));
    renderChatbot();
    fireEvent.click(screen.getByRole("button", { name: /assistant/i }));
    const firstSuggestion = await screen.findByText("Je veux apprendre SAP.");
    fireEvent.click(firstSuggestion);

    await waitFor(() => {
      expect(screen.getByText(/Erreur de connexion/i)).toBeTruthy();
    });
  });
});
