# Limitations

This project is published honestly. Below is what it **does not** do, and the
risks a reviewer should keep in mind. None of these are hidden anywhere in the
product.

---

## 1. Accuracy is guidance, not a guarantee

- The result screen states plainly that a **"low risk" score does not prove a
  message is safe**, and a **"high risk" score does not prove it is dangerous**.
- No detector — rule-based or AI — is perfect. The tool highlights warning signs
  to help people *think carefully*; it does not give verdicts.
- It is **not** a substitute for professional advice or official channels
  (bank fraud desks, the police, regulators, a trusted adult).

## 2. Rule-based checks are not AI

- `Heuristics` is deterministic pattern matching. It can be **evaded** by
  rephrasing and can produce **false positives** (e.g. a legitimate message that
  mentions "OTP").
- These findings are labelled *"Automated rule-based checks"* everywhere and are
  never presented as AI output.

## 3. AI quality depends on the configured model

- AI results come from a third-party large language model. They are
  **probabilistic** and can be wrong, incomplete, or inconsistent.
- The platform constrains and validates the model's output, but cannot guarantee
  correctness. It never presents AI output as established fact.
- With **no AI key configured** (the default), only the rule-based layer runs.
  This is intentional and clearly advertised.

## 4. Languages

- **English and Hausa only.** Yoruba, Igbo and Nigerian Pidgin are not yet
  supported. Hausa uses the Latin script (left-to-right).

## 5. Input types

- **Text only.** Images, screenshots, voice notes, PDFs and documents are not
  analysed (no OCR, no audio transcription).

## 6. Connectivity

- There is **no offline mode yet**. The app requires a connection to the server.
  A PWA / offline-first version is *planned*, not built.
- Free hosting and API calls require internet egress; some free hosts block
  outbound `curl` to AI providers, in which case only rule-based mode runs.

## 7. Child-safety and legal

- The application does **not** currently collect personal data about children
  (no accounts, no names) and does **not** store raw messages by default.
- Before any production rollout that touches children's data, a formal
  child-data-protection review (e.g. NDPR/NDPA compliance) is required.
- Text sent to a third-party AI provider is governed by **that provider's** terms;
  operators must choose a provider whose data-handling policy they accept.

## 8. Security

- Common web risks (SQL injection, XSS, CSRF, session handling, headers) have been
  addressed in the code and reviewed during development.
- The project has **not** undergone a formal, independent penetration test.
- Operators are responsible for HTTPS, server hardening, backups and secrets
  management in their own deployment.

## 9. Testing scope

- 74 automated tests pass (see [`TEST-REPORT.md`](TEST-REPORT.md)).
- **No user testing, field trials, A/B tests, or performance/load benchmarks have
  been conducted.** No such statistics are claimed.

## 10. Not yet implemented (planned)

- Offline / low-bandwidth mode and PWA.
- WhatsApp bot, SMS/USSD gateway for feature phones.
- Yoruba / Igbo / Pidgin localisation.
- Image and screenshot analysis.
- Teacher / school classroom mode.
- Public community fact-check knowledge base.

These are genuine roadmap items, not current capabilities.
