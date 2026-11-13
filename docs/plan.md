# 12-Week Backend Technical Plan

Nov 5, 2026 · @Obada

## How to use this plan

Twelve weeks, about 8–10 hours per week, all building one portfolio project. By week 12 you have a Laravel API with tuned MySQL, tests, Docker, CI, a DDD-style module and a written design doc.

- **The project:** an order/booking API in Laravel (orders, products, stock, payments, users). Every week adds to it. Push to a public GitHub repo from day one.
- **Weekly rhythm:** 2 sessions of learning (concepts), 2–3 sessions of building, 30 minutes on Friday writing notes in your repo's `docs/` folder. Those notes become your interview stories.
- **AI rule:** use AI to explain and to review, but write the core code yourself first. Then ask AI to critique it and decide yourself what to accept.
- **Done means:** each week ends with a commit and one sentence you could say in an interview: *"I reduced X from A to B by doing Y."*

## Phase 1 — MySQL deep dive (weeks 1–3)

Goal: read any query plan, design the right index, and explain locking. This is the gap interviewers probe most for PHP backend roles.

### Week 1 — How MySQL stores and finds data

- [ ] InnoDB basics: pages, clustered index (primary key = the table), secondary indexes point to the primary key
- [ ] B-tree indexes: why `WHERE a = ? AND b > ?` works with index `(a, b)` but not `(b, a)`; the leftmost-prefix rule
- [ ] Read `EXPLAIN` output: `type` (const, ref, range, index, ALL), `key`, `rows`, `filtered`, `Extra` (Using index, Using filesort, Using temporary)
- [ ] Build: seed your project with 1–2 million orders using Laravel factories, so slow queries are actually slow
- [ ] Exercise: write 5 typical queries (orders by user, by date range, by status, totals per month, search by email), run `EXPLAIN` on each before adding any index

### Week 2 — Indexing and query optimization

- [ ] Composite and covering indexes; column order by selectivity and by how the query filters and sorts
- [ ] Why indexes are skipped: functions on columns (`DATE(created_at)`), leading `%LIKE`, implicit type casts, `OR` across columns
- [ ] `EXPLAIN ANALYZE` (MySQL 8) for real timings; the slow query log and `long_query_time`
- [ ] Pagination: `OFFSET` vs keyset (cursor) pagination, and Laravel's `cursorPaginate()`
- [ ] Eloquent traps: N+1 (`with()`, `Model::preventLazyLoading()`), `select *`, counting with `withCount`, chunking with `lazyById()`
- [ ] Exercise: fix your 5 queries; record time before/after in `docs/mysql.md`

### Week 3 — Transactions, locking, schema design

- [ ] ACID, isolation levels (READ COMMITTED vs REPEATABLE READ, MySQL's default), what a phantom read is
- [ ] Row locks, gap locks, `SELECT ... FOR UPDATE` (`lockForUpdate()` in Laravel), deadlocks and how to read `SHOW ENGINE INNODB STATUS`
- [ ] Optimistic locking with a `version` column vs pessimistic locking; when each fits
- [ ] Schema: normalization vs deliberate denormalization, correct data types (`DECIMAL` for money), foreign keys, JSON columns and their limits
- [ ] Zero-downtime migrations on big tables: why `ALTER TABLE` can lock, online DDL, adding columns safely
- [ ] Exercise: implement "place order" that decrements stock safely under concurrency; prove it with a test that runs parallel requests

**Interview check:** explain, without notes, why a query with an index is still slow, and how you would find out.

## Phase 2 — Testing (weeks 4–5)

Goal: tests become a habit, not an afterthought. Many German teams check this in a take-home task or live coding.

### Week 4 — Testing fundamentals with Pest/PHPUnit

- [ ] Test pyramid: unit vs feature (HTTP) vs integration tests; what each costs and catches
- [ ] Laravel feature tests: `RefreshDatabase`, factories, states, `actingAs()`, JSON assertions
- [ ] Fakes: `Queue::fake()`, `Mail::fake()`, `Http::fake()`, `Event::fake()`; when to fake and when not
- [ ] Test doubles: stub vs mock vs fake vs spy (Mockery); avoid mocking what you own
- [ ] Exercise: feature tests for every endpoint of your API, including validation errors and authorization (403s)

### Week 5 — Test quality and TDD

- [ ] TDD loop (red → green → refactor): build one new feature (discount codes) test-first
- [ ] Code coverage with Xdebug or PCOV; aim for meaningful coverage of business logic, not 100%
- [ ] Mutation testing with Infection (or Pest's mutation plugin): find tests that pass but check nothing
- [ ] Static analysis: PHPStan/Larastan at level 6+, and PHP-CS-Fixer or Laravel Pint for style
- [ ] Exercise: one `composer test` command that runs Pint, PHPStan and the tests; you will reuse it in CI in week 7

**Interview check:** explain the difference between a mock and a fake, and show a test you wrote first.

## Phase 3 — Docker and CI/CD (weeks 6–7)

Goal: anyone can clone your repo, run one command, and get the full stack; every push is tested automatically.

### Week 6 — Docker done properly

- [ ] Images vs containers vs volumes vs networks; layer caching and why order of `COPY` lines matters
- [ ] Write your own Dockerfile (not Sail): multi-stage build — Composer stage, then a slim PHP-FPM runtime stage; non-root user; OPcache on
- [ ] Docker Compose stack: app (PHP-FPM), Nginx, MySQL, Redis, queue worker, scheduler; healthchecks and `depends_on`
- [ ] Config through environment variables; never bake `.env` or secrets into the image
- [ ] Linux you will need: `ps`, `top`/`htop`, `df`/`du`, `journalctl`, `tail -f`, file permissions, `curl` for debugging
- [ ] Nginx + PHP-FPM basics: how a request flows, `pm.max_children`, reading the error log
- [ ] Exercise: `docker compose up` brings up the whole project on a clean machine; image size under ~150 MB

### Week 7 — CI/CD with GitHub Actions

- [ ] Pipeline 1 (on every pull request): install with cache → Pint → PHPStan → tests against a MySQL service container
- [ ] Pipeline 2 (on merge to main): build the Docker image and push it to GitHub Container Registry, tagged with the commit SHA
- [ ] Branch protection: PRs require green checks before merge
- [ ] Deployment concepts: blue-green and rolling deploys, running migrations safely during deploy, rollback
- [ ] Optional: deploy to a small VPS (Hetzner is popular in Germany and cheap) with Compose, via the pipeline
- [ ] Exercise: add the CI status badge to your README

**Interview check:** walk through what happens from `git push` to code running in production.

## Phase 4 — Clean architecture, DDD and Symfony (weeks 8–9)

Goal: talk about design with confidence, and be employable at the many German companies that use Symfony.

### Week 8 — Design principles and DDD

- [ ] SOLID with real examples from your own code; dependency injection and Laravel's service container
- [ ] Patterns you will actually be asked about: Strategy, Factory, Repository, Adapter, Observer/Events
- [ ] DDD strategic: ubiquitous language, bounded contexts (e.g. Ordering vs Billing vs Inventory), context maps
- [ ] DDD tactical: entities vs value objects (`Money`, `Email`), aggregates and their invariants, domain events, repositories as interfaces
- [ ] Layering: hexagonal (ports and adapters) — domain code with no Laravel imports; Laravel lives in the infrastructure layer
- [ ] Exercise: refactor the Ordering part of your project into `src/Ordering/{Domain,Application,Infrastructure}`; `Order` aggregate enforces "cannot ship an unpaid order"; unit-test the domain with no database

### Week 9 — Symfony fundamentals

- [ ] Map what you know: routes/controllers, Doctrine ORM vs Eloquent (Data Mapper vs Active Record — a classic interview question), Twig vs Blade, Messenger vs Laravel queues
- [ ] Symfony's DI container: services.yaml, autowiring, tagged services
- [ ] Doctrine: entities, migrations, relations, the Unit of Work, `flush()`
- [ ] API Platform basics (widely used in German Symfony shops)
- [ ] Exercise: rebuild 3–4 endpoints of your API in a small Symfony app with tests; reuse the framework-free domain code from week 8 to show why the layering pays off

**Interview check:** explain Active Record vs Data Mapper, and draw your bounded contexts on a whiteboard.

## Phase 5 — Scaling, system design and cloud basics (weeks 10–11)

Goal: answer "how would you scale this?" with concrete trade-offs, at the level expected of a mid/senior backend developer.

### Week 10 — Redis, queues and reliability

- [ ] Caching patterns: cache-aside, TTLs, cache invalidation, cache stampede (`Cache::lock`, `flexible()`)
- [ ] Redis beyond cache: rate limiting, distributed locks, sessions
- [ ] Queues: idempotent jobs, retries with backoff, failed jobs, Horizon; at-least-once delivery means jobs can run twice
- [ ] Outbox pattern: save the order and its domain event in one transaction, publish afterwards
- [ ] Observability: structured logs (JSON), correlation IDs per request, basic metrics; know what Sentry, Prometheus and Grafana are for
- [ ] Exercise: move order confirmation emails and stock sync to idempotent queued jobs; cache the product catalogue; add a rate limit to the login endpoint

### Week 11 — System design and AWS basics

- [ ] Scaling path: vertical → horizontal app servers behind a load balancer → stateless sessions → read replicas → caching → queues → splitting services only when needed
- [ ] Trade-offs to discuss: monolith vs microservices (a modular monolith is often the right answer), sync REST vs async events, consistency vs availability
- [ ] API design: REST conventions, versioning, pagination, idempotency keys for payments, OpenAPI docs
- [ ] Security basics: OWASP Top 10, SQL injection, mass assignment, auth with Sanctum/JWT, secrets management
- [ ] AWS core services only: EC2, RDS (MySQL), S3, SQS, ElastiCache, IAM, CloudWatch; how your project would map onto them
- [ ] Exercise: write `docs/architecture.md` for your project — a diagram, data flow, and a section "How this scales to 100x traffic"
- [ ] Practice 2 classic questions aloud: design a URL shortener; design an order/checkout system

**Interview check:** in 30 minutes, design a checkout for 10,000 orders per minute and defend each choice.

## Week 12 — Portfolio polish and interview prep

Goal: turn twelve weeks of work into something a recruiter understands in 2 minutes.

- [ ] README: what the project does, architecture diagram, how to run it (one command), test and CI badges, and a "Decisions" section linking your `docs/` notes
- [ ] Pick your 5 best stories (one per phase) in the format problem → what you did → measured result; practise them in English and in German
- [ ] Add an AI feature in Laravel: call an LLM API to summarise or classify order notes, behind an interface with a fake for tests — shows you use AI as an engineer, not just as autocomplete
- [ ] Do 2 timed practice tasks: a small REST API in 3 hours; a code review of messy PHP in 45 minutes
- [ ] Mock interview with a friend or AI: MySQL, testing, Docker, DDD, system design (one round each)

**From here:** keep applying while you continue learning. Repeat any phase where interviews show a weak spot.

## Resources

One main resource per topic is enough; finish it before adding another.

| Topic | Main resource | Type |
| --- | --- | --- |
| MySQL indexing | *Use The Index, Luke* (Markus Winand, free online) | Website |
| MySQL internals | *High Performance MySQL*, 4th edition (O'Reilly) | Book |
| MySQL / Eloquent | Aaron Francis's MySQL and Eloquent performance material (PlanetScale, Laracasts) | Video |
| Testing | Pest and PHPUnit official docs; Laracasts testing series | Docs + video |
| Docker | Official Docker docs "Get started" and Compose reference | Docs |
| CI/CD | GitHub Actions docs, "Building and testing PHP" | Docs |
| Design patterns | *Refactoring.Guru* (free online) | Website |
| DDD | *Domain-Driven Design Distilled* (Vaughn Vernon) — short; skip the big Evans book for now | Book |
| Symfony | SymfonyCasts, "Symfony fundamentals" and Doctrine tracks | Video |
| System design | *Designing Data-Intensive Applications* (Kleppmann), chapters 1–3, 5, 7 | Book |

Note: course and book editions change; check the latest version before buying.
