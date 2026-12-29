# Provider integration (not configured)

You said you do not have an API provider yet. The starter therefore stores requests as `pending` for manual review and does not send orders to any third party.

When selecting a provider, verify:
- The provider is authorised to deliver the service and its terms allow the use case.
- API documentation, authentication, pricing, refund policy, rate limits and support are clear.
- It does not require customers' passwords, OTPs, session cookies or account access.
- The service complies with TikTok, Meta, Instagram, YouTube and Telegram policies.

Add integration only on the server. Keep API secrets in environment variables, validate signed webhooks, use idempotency keys, and log provider request IDs without storing sensitive credentials.
