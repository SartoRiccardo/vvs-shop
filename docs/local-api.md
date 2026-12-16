# Local Admin API

Private admin API for scripts/MCP/label-maker hooks. **The bearer token has full
admin power — never expose `/api/local` publicly and never commit the token.**

Setup: `LOCAL_API_TOKEN=<32+ hex chars>` in `.env` (routes don't even register
without a strong token). All requests: `Authorization: Bearer $TOKEN`.

Base: `http://localhost/api/local`

```bash
TOKEN=$(grep LOCAL_API_TOKEN .env | cut -d= -f2)
curl -s -H "Authorization: Bearer $TOKEN" http://localhost/api/local/...
```

## Config (core_config — the admin settings)

```
GET  /config/{key}                 → {key, value}
POST /config                       {key, value}  or  {configs: {k: v, ...}}
```

Config writes auto-clear the app cache (system_config reads through a cached
repository — without the clear, reads go stale).

## Cache

```
POST /cache/clear                  {what: all|response|config|view}
```

## Polls

```
GET    /polls
POST   /polls                      {question, slug?, status?, options?: [{label, sort_order?}]}
PUT    /polls/{id}                 {question?, slug?, status?, ends_at?, options?: [...]}
DELETE /polls/{id}
```

## Campaigns & mail

```
GET  /campaigns
POST /campaigns/run                — run the campaign scheduler pass now
POST /mail/send                    {to, subject?, body?} — body given = raw HTML;
                                   no body = sends the active newsletter template
                                   (with per-recipient verify-link tokens)
```

## Newsletter subscribers

```
GET    /subscribers
POST   /subscribers                {email, is_subscribed?}
DELETE /subscribers/{id}
```

## Orders (shipping-label fodder)

```
GET /orders                        ?status=pending&limit=50
GET /orders/{id}                   id or increment_id → full detail: items
                                   (sku/name/qty/weight/options), shipping +
                                   billing addresses, customer, method
```

## Security notes

- Token compared with `hash_equals` (no timing leaks); missing/weak token = routes
  don't exist at all
- Rate limited 60/min
- Only ever bind this host privately; if you tunnel it, protect the tunnel
