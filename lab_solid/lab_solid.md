# Lab: lab-code-solid — Discovering the SOLID Principles

> **Project:** Create a mini-framework MVC
> **Learner:** HAMMAM BADREDDINE
> **Mode:** Without Live Coding
> **Language used in examples:** PHP 8+ (the ideas apply the same way in Java, C#, JS/TS, Python)

---

## 1. Objective

Discover the five **SOLID** principles (**SRP, OCP, LSP, ISP, DIP**). For each principle you must:

1. Understand its **goal** (what problem it solves).
2. Write a **functional code example** based on the features of the technical project (the mini MVC framework: Router, Controller, Model, View, Request/Response, Database, Logger...).
3. **Test** the examples.
4. **Document the results** (what was wrong, what you changed, what you observed).

---

## 2. Quick Overview

| Letter | Principle | One-sentence idea | MVC example |
|---|---|---|---|
| **S** | Single Responsibility | A class should have **one reason to change** | Controller handles HTTP flow only, not SQL or HTML |
| **O** | Open/Closed | Open for **extension**, closed for **modification** | Add a new response format without editing the Controller |
| **L** | Liskov Substitution | A subclass must be usable **anywhere its parent is** without breaking behavior | Any `Model` child can replace `Model` safely |
| **I** | Interface Segregation | Many **small** interfaces beat one big one | `Readable` / `Writable` instead of one giant `Repository` |
| **D** | Dependency Inversion | Depend on **abstractions**, not concrete classes | Controller depends on `LoggerInterface`, not `FileLogger` |

---

## 3. Suggested Project Structure

```
lab-code-solid/
├── README.md                  # this file (or your report)
├── src/
│   ├── srp/
│   │   ├── bad.php
│   │   └── good.php
│   ├── ocp/
│   │   ├── bad.php
│   │   └── good.php
│   ├── lsp/
│   │   ├── bad.php
│   │   └── good.php
│   ├── isp/
│   │   ├── bad.php
│   │   └── good.php
│   └── dip/
│       ├── bad.php
│       └── good.php
└── tests/
    └── run_all.php
```

For each principle: **`bad.php`** = violation, **`good.php`** = refactored version.

---

## 4. S — Single Responsibility Principle (SRP)

### 4.1 Goal
A class should have **only one reason to change**. If a class does routing + SQL + HTML rendering, any change in one area risks breaking the others.

### 4.2 Violation (`srp/bad.php`)

```php
<?php
class UserController
{
    public function show(int $id): void
    {
        // 1) database access
        $pdo = new PDO('sqlite::memory:');
        $pdo->exec("CREATE TABLE users (id INTEGER, name TEXT)");
        $pdo->exec("INSERT INTO users VALUES (1, 'Badreddine')");
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // 2) logging
        file_put_contents('app.log', "User $id requested\n", FILE_APPEND);

        // 3) HTML rendering
        echo "<h1>" . htmlspecialchars($user['name']) . "</h1>";
    }
}

(new UserController())->show(1);
```

**Problem:** this class changes if the DB changes, if the log format changes, **or** if the HTML changes → 3 reasons to change.

### 4.3 Refactor (`srp/good.php`)

```php
<?php
class UserRepository
{
    public function __construct(private PDO $pdo) {}

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }
}

class FileLogger
{
    public function log(string $msg): void
    {
        file_put_contents('app.log', $msg . PHP_EOL, FILE_APPEND);
    }
}

class UserView
{
    public function render(array $user): string
    {
        return "<h1>" . htmlspecialchars($user['name']) . "</h1>";
    }
}

class UserController
{
    public function __construct(
        private UserRepository $repo,
        private FileLogger $logger,
        private UserView $view
    ) {}

    public function show(int $id): string
    {
        $this->logger->log("User $id requested");
        $user = $this->repo->find($id);
        return $user ? $this->view->render($user) : "<h1>404</h1>";
    }
}

// --- usage / test ---
$pdo = new PDO('sqlite::memory:');
$pdo->exec("CREATE TABLE users (id INTEGER, name TEXT)");
$pdo->exec("INSERT INTO users VALUES (1, 'Badreddine')");

$controller = new UserController(new UserRepository($pdo), new FileLogger(), new UserView());
echo $controller->show(1);
```

### 4.4 Expected result
`<h1>Badreddine</h1>` and a line `User 1 requested` in `app.log`.

---

## 5. O — Open/Closed Principle (OCP)

### 5.1 Goal
Add new behavior **by adding new code**, not by editing existing, already-tested code.

### 5.2 Violation (`ocp/bad.php`)

```php
<?php
class ResponseRenderer
{
    public function render(array $data, string $format): string
    {
        if ($format === 'json') {
            return json_encode($data);
        } elseif ($format === 'xml') {
            $xml = new SimpleXMLElement('<root/>');
            array_walk_recursive($data, fn($v, $k) => $xml->addChild($k, $v));
            return $xml->asXML();
        }
        // adding "csv" => we must EDIT this class again
        throw new InvalidArgumentException("Unknown format");
    }
}
```

### 5.3 Refactor (`ocp/good.php`)

```php
<?php
interface Renderer
{
    public function render(array $data): string;
}

class JsonRenderer implements Renderer
{
    public function render(array $data): string { return json_encode($data); }
}

class CsvRenderer implements Renderer   // NEW feature = NEW class, nothing edited
{
    public function render(array $data): string
    {
        return implode(",", array_keys($data)) . "\n" . implode(",", array_values($data));
    }
}

class Response
{
    public function __construct(private Renderer $renderer) {}

    public function send(array $data): string
    {
        return $this->renderer->render($data);
    }
}

// --- usage / test ---
$data = ['id' => 1, 'name' => 'Badreddine'];
echo (new Response(new JsonRenderer()))->send($data) . PHP_EOL;
echo (new Response(new CsvRenderer()))->send($data) . PHP_EOL;
```

### 5.4 Expected result
```
{"id":1,"name":"Badreddine"}
id,name
1,Badreddine
```

---

## 6. L — Liskov Substitution Principle (LSP)

### 6.1 Goal
If `B extends A`, then you must be able to use `B` **wherever `A` is expected** without surprises (no unexpected exceptions, no weaker guarantees).

### 6.2 Violation (`lsp/bad.php`)

```php
<?php
class Model
{
    public function save(array $data): bool
    {
        echo "Saved: " . json_encode($data) . PHP_EOL;
        return true;
    }
}

class ReadOnlyModel extends Model
{
    public function save(array $data): bool
    {
        throw new LogicException("Read-only model cannot save!"); // breaks the contract
    }
}

function persist(Model $m) { $m->save(['x' => 1]); }

persist(new Model());          // OK
persist(new ReadOnlyModel());  // 💥 crashes
```

### 6.3 Refactor (`lsp/good.php`)

```php
<?php
interface Readable { public function find(int $id): ?array; }
interface Writable { public function save(array $data): bool; }

class ArticleModel implements Readable, Writable
{
    public function find(int $id): ?array { return ['id' => $id, 'title' => 'Hello']; }
    public function save(array $data): bool { echo "Saved: " . json_encode($data) . PHP_EOL; return true; }
}

class ReportModel implements Readable   // no fake save()
{
    public function find(int $id): ?array { return ['id' => $id, 'total' => 42]; }
}

function persist(Writable $m) { $m->save(['x' => 1]); }
function display(Readable $m) { print_r($m->find(1)); }

// --- usage / test ---
persist(new ArticleModel());   // OK
display(new ReportModel());    // OK
// persist(new ReportModel()); // impossible: caught at design level
```

### 6.4 Expected result
No exception: each class is only used where its **contract** allows.

---

## 7. I — Interface Segregation Principle (ISP)

### 7.1 Goal
No class should be forced to implement methods it doesn't use. Prefer **small, focused** interfaces.

### 7.2 Violation (`isp/bad.php`)

```php
<?php
interface Repository
{
    public function find(int $id): ?array;
    public function save(array $data): bool;
    public function delete(int $id): bool;
    public function export(): string;
}

class LogRepository implements Repository
{
    public function find(int $id): ?array { return ['id' => $id]; }
    public function save(array $data): bool { return true; }
    public function delete(int $id): bool { throw new BadMethodCallException("Logs can't be deleted"); }
    public function export(): string { throw new BadMethodCallException("Not supported"); }
}
```

### 7.3 Refactor (`isp/good.php`)

```php
<?php
interface Finder    { public function find(int $id): ?array; }
interface Saver     { public function save(array $data): bool; }
interface Deleter   { public function delete(int $id): bool; }
interface Exporter  { public function export(): string; }

class LogRepository implements Finder, Saver
{
    public function find(int $id): ?array { return ['id' => $id, 'msg' => 'log']; }
    public function save(array $data): bool { echo "Log saved\n"; return true; }
}

class UserRepository implements Finder, Saver, Deleter, Exporter
{
    public function find(int $id): ?array { return ['id' => $id, 'name' => 'Badreddine']; }
    public function save(array $data): bool { echo "User saved\n"; return true; }
    public function delete(int $id): bool { echo "User $id deleted\n"; return true; }
    public function export(): string { return "id,name\n1,Badreddine"; }
}

// --- usage / test ---
$logs = new LogRepository();
$logs->save(['msg' => 'hello']);

$users = new UserRepository();
$users->delete(1);
echo $users->export() . PHP_EOL;
```

### 7.4 Expected result
Every class implements **only** what it really supports; no method throws "not supported".

---

## 8. D — Dependency Inversion Principle (DIP)

### 8.1 Goal
High-level modules (Controller) must not depend on low-level modules (concrete Logger, concrete DB). Both depend on **abstractions** (interfaces), injected from outside.

### 8.2 Violation (`dip/bad.php`)

```php
<?php
class FileLogger
{
    public function log(string $m): void { file_put_contents('app.log', $m . "\n", FILE_APPEND); }
}

class OrderController
{
    private FileLogger $logger;

    public function __construct()
    {
        $this->logger = new FileLogger();   // hard-coded dependency
    }

    public function create(): void { $this->logger->log("Order created"); }
}
```

**Problem:** impossible to switch to a database logger or to test with a fake logger.

### 8.3 Refactor (`dip/good.php`)

```php
<?php
interface LoggerInterface { public function log(string $m): void; }

class FileLogger implements LoggerInterface
{
    public function log(string $m): void { file_put_contents('app.log', $m . "\n", FILE_APPEND); }
}

class ArrayLogger implements LoggerInterface   // useful for tests
{
    public array $logs = [];
    public function log(string $m): void { $this->logs[] = $m; }
}

class OrderController
{
    public function __construct(private LoggerInterface $logger) {}   // injected abstraction

    public function create(): void { $this->logger->log("Order created"); }
}

// --- usage / test ---
$fake = new ArrayLogger();
(new OrderController($fake))->create();
var_dump($fake->logs === ["Order created"]);   // bool(true)

(new OrderController(new FileLogger()))->create();   // writes to app.log
```

### 8.4 Expected result
`bool(true)` and a new line in `app.log`. The controller never knows which logger it uses.

---

## 9. Tests (`tests/run_all.php`)

Simple test runner without any library:

```php
<?php
function check(string $name, bool $condition): void
{
    echo ($condition ? "[PASS] " : "[FAIL] ") . $name . PHP_EOL;
}

// DIP test example
require __DIR__ . '/../src/dip/good.php';
$fake = new ArrayLogger();
(new OrderController($fake))->create();
check("DIP: controller logs through injected logger", $fake->logs === ["Order created"]);

// Add one check() per principle:
// check("SRP: UserView renders escaped HTML", ...);
// check("OCP: CsvRenderer works without editing Response", ...);
// check("LSP: ArticleModel usable as Writable", ...);
// check("ISP: LogRepository has no delete()", !method_exists(new LogRepository(), 'delete'));
```

Run:

```bash
php tests/run_all.php
```

---

## 10. Application to the Mini MVC Framework

Apply the principles to your real project:

| Principle | Where to apply it in your mini-framework |
|---|---|
| **SRP** | Separate `Router`, `Request`, `Response`, `Controller`, `Model`, `View`, `Database` |
| **OCP** | Add new route types, middlewares or renderers without editing the core `Router`/`Response` |
| **LSP** | All controllers/models extending `BaseController`/`BaseModel` behave consistently |
| **ISP** | Split interfaces: `Findable`, `Persistable`, `Deletable`, `Renderable`... |
| **DIP** | Inject `DatabaseInterface`, `LoggerInterface`, `ViewInterface` into controllers via a small **DI container** |

### Mini checklist
- [ ] No controller calls `new` on a concrete service
- [ ] No class mixes SQL + HTML + HTTP logic
- [ ] New output format = new class only
- [ ] No method throws "not implemented / not supported"
- [ ] Every dependency is typed against an interface

---

## 11. Results Documentation (to fill in)

### 11.1 Summary table

| Principle | Violation found | Refactoring done | Test result | Observations |
|---|---|---|---|---|
| SRP | | | ☐ PASS ☐ FAIL | |
| OCP | | | ☐ PASS ☐ FAIL | |
| LSP | | | ☐ PASS ☐ FAIL | |
| ISP | | | ☐ PASS ☐ FAIL | |
| DIP | | | ☐ PASS ☐ FAIL | |

### 11.2 Per-principle report template

```
## <Principle name>
- Objective understood:
- Bad code (what was wrong):
- Good code (what I changed):
- How I tested it:
- Output / screenshot:
- Benefits observed:
- Difficulties met:
```

### 11.3 Final conclusion (3–5 lines)
- Which principle was the hardest to apply, and why?
- Which one improved your mini-framework the most?
- How would the code be harder to maintain without SOLID?

---

## 12. Deliverables

- [ ] Source code for the 5 principles (`bad` + `good` versions)
- [ ] Test script with PASS/FAIL output
- [ ] This README completed with the results (section 11)
- [ ] Git repository with clear commits (e.g. `feat(srp): split UserController`)

---

## 13. Cheat Sheet

```
S  → 1 class = 1 job
O  → extend by adding, not by editing
L  → child can replace parent safely
I  → small interfaces, no useless methods
D  → depend on interfaces, inject dependencies
```