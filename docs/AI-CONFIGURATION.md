# Genuine AI configuration & the honesty model

This document explains exactly how AI is used, how to enable it, and why the
platform is trustworthy even when AI is **not** configured.

---

## 1. The honesty model

The platform runs **two clearly separated analysis layers**:

| Layer | What it is | How it is labelled |
|---|---|---|
| Rule-based | Deterministic regex / pattern rules in `src/Heuristics.php` | **"Automated rule-based checks"** (`source = heuristic`) |
| AI | A real call to a configured model API | **"AI"** (`source = ai`) |

Guarantees:

1. **Pattern matching is never called AI.** Every result screen, the database, and
   the JSON API label rule-based findings as their own category.
2. **AI output is never fabricated.** When no provider is configured,
   `NullProvider` returns `available = false` with a plain explanation, and the
   result screen says:

   > *"AI analysis is not available for this deployment, so this result is based on
   > automated rule-based checks only. No AI output has been invented."*

3. **The score is transparent.** With AI available the final score is
   `round(0.6 × ai_score + 0.4 × rule_score)`. Without AI it is the rule score.
4. **Source is persisted.** `analysis_signals.source` is `ENUM('heuristic','ai')`,
   so the distinction survives into the database and the admin views.
5. **Failures degrade honestly.** If the API key is invalid or the API is
   unreachable, the error is surfaced and the app falls back to rule-based results
   — it does **not** invent an AI answer.

You can verify the honesty model in two automated tests:
`AnalyzerTest → "with no AI configured, score equals the rule-based score"` and
`"unconfigured AI exposes a clear, honest message"`.

---

## 2. Supported providers

`ProviderFactory` selects a provider from `AI_PROVIDER`:

| `AI_PROVIDER` | Class | Notes |
|---|---|---|
| `openai` | `OpenAICompatibleProvider` | `https://api.openai.com/v1` |
| `groq` | `OpenAICompatibleProvider` | `https://api.groq.com/openai/v1` (fast, has a free tier) |
| `deepseek` | `OpenAICompatibleProvider` | `https://api.deepseek.com/v1` |
| `openrouter` | `OpenAICompatibleProvider` | `https://openrouter.ai/api/v1` |
| `gemini` | `GeminiProvider` | Google Generative Language API |
| *(anything else / empty)* | `NullProvider` | No AI — rule-based only |

Any OpenAI-**compatible** endpoint works by setting `AI_PROVIDER=openai` and
pointing `AI_BASE_URL` at the endpoint.

---

## 3. Enabling AI

1. Get an API key from your chosen provider.
2. Edit `.env`:

   ```env
   AI_ENABLED=true
   AI_PROVIDER=groq
   AI_API_KEY=<your key>
   AI_MODEL=llama-3.3-70b-versatile
   AI_BASE_URL=https://api.groq.com/openai/v1
   AI_TIMEOUT=25
   AI_MAX_TOKENS=900
   AI_TEMPERATURE=0.2
   ```

3. Reload the app.

   - The admin dashboard's **AI provider status** changes from
     *"Not configured — rule-based checks only"* to the provider/model name.
   - New analyses include a genuine AI layer, and AI-sourced warning signs are
     marked `AI` in the result view.

---

## 4. What the model is asked to do

`src/AI/Prompt.php` sends a fixed system prompt that:

- Restricts the model to analysing **only the supplied message**.
- Forbids inventing facts, statistics, names or links.
- Requires a single JSON object with this shape:

  ```json
  {
    "risk_level": "low|medium|high",
    "risk_score": 0,
    "category": "misinformation|scam|phishing|harassment|harmful_content|none|other",
    "is_scam": false,
    "summary": "plain-language summary",
    "advice": "what to do next",
    "warning_signs": [
      {"code":"...","label":"...","explanation":"...","severity":"low|medium|high"}
    ]
  }
  ```

- Requests the human-readable text in the current language (English or Hausa).

`AiResponseMapper` then **validates** the response: unknown risk levels become
`unknown`, unknown categories become `other`, scores are clamped to 0–100,
invalid severities downgrade to `low`, and long text is truncated. Malformed
values are never trusted.

---

## 5. Cost, privacy and safety notes

- **Cost:** each analysis is one short API call. Token use is bounded by
  `AI_MAX_TOKENS`; temperature is low (`0.2`) for consistency.
- **Privacy:** the message text is sent to the chosen provider only for the
  duration of the request. The app itself does not store the raw message by
  default. **Choose a provider whose data-handling terms you are comfortable with
  before sending children's message text to it.**
- **No training on user data by us:** the platform does not use submitted messages
  to train anything.
- **Bias and error:** LLM output is probabilistic. The UI always frames results as
  *guidance, not a guarantee*, and encourages confirming important information
  with a trusted adult or official source.

---

## 6. Testing the AI path without a paid key

- `tests/cases/AnalyzerTest.php` includes a `StubAiProvider` that simulates a
  **successful** AI response, so the 60/40 blend, signal labelling and category
  handling are all tested deterministically without any network call.
- The live `NullProvider` path is tested too, confirming the honest
  "not configured" behaviour.
