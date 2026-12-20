# Lab: Mini MVC Blog (Simple Version)

**Level:** Beginner | **Time:** about 1h30 | **Needs:** PHP 8 and a text editor (check with `php -v`)

**Example:** a blog with two entities: **Article** (main class) and **Category** (classification class).

---

## Part A. Understand (10 min)

### A1. The 5 layers in one table

| Layer | Its only job | Example in our blog |
|---|---|---|
| **Router** | Read the URL and pick who handles it | `?page=article` goes to `ArticleController::show` |
| **Controller** | Receive the request, ask the Service, choose the View | `show()` |
| **Service** | Business logic: get, sort, filter data | `getAllArticles()` |
| **Model** | Describe the data | `Article`, `Category` |
| **View** | Show the data as HTML | `show.php` |

### A2. The flow of a request

```
Browser: index.php?page=article&id=2
   │
   ▼
ROUTER ──► CONTROLLER ──► SERVICE ──► MODEL
                │
                └──────► VIEW ──► HTML to the browser
```

### A3. Who is allowed to know whom?

```
Router ──► Controller ──► Service ──► Model
                │
                └──► View
```

- The **Model** knows nobody.
- The **View** only displays variables it receives.
- Never put HTML in a Service. Never put business logic in a View.

### A4. The data

```
Category (id, name)  1 ─────── *  Article (id, title, content, category)
```

One category has many articles. One article has one category.

---

## Part B. Build (60 min)

### Step 0. Create the folders

```
mini-blog/
├── index.php
├── Router.php
├── Models/
│   ├── Category.php
│   └── Article.php
├── Services/
│   └── BlogService.php
├── Controllers/
│   └── ArticleController.php
└── Views/
    ├── header.php
    ├── footer.php
    ├── list.php
    ├── show.php
    └── 404.php
```

Create the empty files too. We fill them one by one.

---

### Step 1. Model: `Category`

**Goal:** describe a category.

`Models/Category.php`
```php
<?php

class Category
{
    public $id;
    public $name;

    public function __construct($id, $name)
    {
        $this->id = $id;
        $this->name = $name;
    }
}
```

**How it works:** the class only stores data. `$this` means "this object".

---

### Step 2. Model: `Article`

**Goal:** describe an article. It contains a `Category`.

`Models/Article.php`
```php
<?php

class Article
{
    public $id;
    public $title;
    public $content;
    public $category;   // a Category object

    public function __construct($id, $title, $content, $category)
    {
        $this->id = $id;
        $this->title = $title;
        $this->content = $content;
        $this->category = $category;
    }
}
```

**How it works:** to get the category name of an article, write `$article->category->name`.

---

### Step 3. Service: `BlogService`

**Goal:** give data to the Controller. We use fake data in arrays (instead of a database).

`Services/BlogService.php`
```php
<?php

class BlogService
{
    private $categories = [];
    private $articles = [];

    public function __construct()
    {
        $php  = new Category(1, 'PHP');
        $html = new Category(2, 'HTML');

        $this->categories = [$php, $html];

        $this->articles = [
            new Article(1, 'Hello PHP',   'PHP runs on the server.',       $php),
            new Article(2, 'What is MVC?', 'MVC splits code in layers.',   $php),
            new Article(3, 'HTML basics', 'HTML builds the page structure.', $html),
        ];
    }

    // Business rule: newest article first
    public function getAllArticles()
    {
        return array_reverse($this->articles);
    }

    public function getArticleById($id)
    {
        foreach ($this->articles as $article) {
            if ($article->id == $id) {
                return $article;
            }
        }
        return null;   // not found
    }

    public function getCategoryById($id)
    {
        foreach ($this->categories as $category) {
            if ($category->id == $id) {
                return $category;
            }
        }
        return null;
    }

    public function getArticlesByCategory($categoryId)
    {
        $result = [];
        foreach ($this->getAllArticles() as $article) {
            if ($article->category->id == $categoryId) {
                $result[] = $article;
            }
        }
        return $result;
    }
}
```

**How it works:** each method answers one question ("give me all articles", "give me article 2"...). When nothing is found, it returns `null`.

#### Quick check (optional)

Create a temporary file `test.php` in `mini-blog/`:

```php
<?php
require 'Models/Category.php';
require 'Models/Article.php';
require 'Services/BlogService.php';

$service = new BlogService();
foreach ($service->getAllArticles() as $a) {
    echo $a->title . ' (' . $a->category->name . ")\n";
}
```

Run `php test.php`. Expected:

```
HTML basics (HTML)
What is MVC? (PHP)
Hello PHP (PHP)
```

Delete `test.php` when it works.

---

### Step 4. Views: the HTML

**Goal:** display data. A View only uses the variables the Controller prepared.

`Views/header.php`
```php
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Mini Blog</title>
</head>
<body>
    <nav>
        <a href="index.php">Home</a> |
        <a href="index.php?page=category&id=1">PHP</a> |
        <a href="index.php?page=category&id=2">HTML</a>
    </nav>
    <hr>
```

`Views/footer.php`
```php
</body>
</html>
```

`Views/list.php` (uses `$heading` and `$articles`)
```php
<?php require 'Views/header.php'; ?>

<h1><?= htmlspecialchars($heading) ?></h1>

<?php foreach ($articles as $article): ?>
    <h2>
        <a href="index.php?page=article&id=<?= $article->id ?>">
            <?= htmlspecialchars($article->title) ?>
        </a>
    </h2>
    <p>Category: <?= htmlspecialchars($article->category->name) ?></p>
<?php endforeach; ?>

<?php require 'Views/footer.php'; ?>
```

`Views/show.php` (uses `$article`)
```php
<?php require 'Views/header.php'; ?>

<h1><?= htmlspecialchars($article->title) ?></h1>
<p>Category: <?= htmlspecialchars($article->category->name) ?></p>
<p><?= htmlspecialchars($article->content) ?></p>

<?php require 'Views/footer.php'; ?>
```

`Views/404.php`
```php
<?php require 'Views/header.php'; ?>

<h1>404</h1>
<p>Page not found.</p>

<?php require 'Views/footer.php'; ?>
```

**How it works:**
- `<?= ... ?>` prints a value.
- `htmlspecialchars()` protects against HTML injection. Use it every time you print text.
- The only logic in a View is display logic (`foreach`).

---

### Step 5. Controller: `ArticleController`

**Goal:** connect the Service and the Views.

`Controllers/ArticleController.php`
```php
<?php

class ArticleController
{
    private $service;

    public function __construct($service)
    {
        $this->service = $service;
    }

    // Page: home
    public function index()
    {
        $heading  = 'All articles';
        $articles = $this->service->getAllArticles();

        require 'Views/list.php';
    }

    // Page: article (needs ?id=...)
    public function show()
    {
        $id = $_GET['id'] ?? 0;
        $article = $this->service->getArticleById($id);

        if ($article === null) {
            http_response_code(404);
            require 'Views/404.php';
            return;
        }

        require 'Views/show.php';
    }

    // Page: category (needs ?id=...)
    public function category()
    {
        $id = $_GET['id'] ?? 0;
        $category = $this->service->getCategoryById($id);

        if ($category === null) {
            http_response_code(404);
            require 'Views/404.php';
            return;
        }

        $heading  = 'Category: ' . $category->name;
        $articles = $this->service->getArticlesByCategory($id);

        require 'Views/list.php';
    }
}
```

**How it works:** every method follows the same 3 steps:
1. Read the request (`$_GET`).
2. Ask the Service.
3. Load a View (variables like `$articles` are visible inside the View).

The Controller has no business rule and no HTML.

---

### Step 6. Router

**Goal:** choose the Controller method from the URL.

Our URLs look like `index.php?page=article&id=2`. The `page` value tells which method to call.

`Router.php`
```php
<?php

class Router
{
    private $routes = [];

    // Register a page: its name, the controller, the method to call
    public function add($page, $controller, $method)
    {
        $this->routes[$page] = [$controller, $method];
    }

    // Find the page in the URL and call the matching method
    public function run()
    {
        $page = $_GET['page'] ?? 'home';

        if (isset($this->routes[$page])) {
            $controller = $this->routes[$page][0];
            $method     = $this->routes[$page][1];
            $controller->$method();
        } else {
            http_response_code(404);
            require 'Views/404.php';
        }
    }
}
```

**How it works:** the Router is a small address book: `'article' => ArticleController::show`. It does not know what an article is.

---

### Step 7. `index.php`: put everything together

**Goal:** the single entry point. Every request starts here.

`index.php`
```php
<?php

// 1. Load all the classes
require 'Models/Category.php';
require 'Models/Article.php';
require 'Services/BlogService.php';
require 'Controllers/ArticleController.php';
require 'Router.php';

// 2. Create the objects
$service    = new BlogService();
$controller = new ArticleController($service);
$router     = new Router();

// 3. Declare the routes
$router->add('home',     $controller, 'index');
$router->add('article',  $controller, 'show');
$router->add('category', $controller, 'category');

// 4. Run
$router->run();
```

---

## Part C. Run and test (10 min)

In your terminal, go to the `mini-blog` folder and run:

```bash
php -S localhost:8000
```

Test these URLs:

| URL | Expected result |
|---|---|
| `http://localhost:8000/index.php` | 3 articles, "HTML basics" first |
| `http://localhost:8000/index.php?page=article&id=2` | Article "What is MVC?" |
| `http://localhost:8000/index.php?page=category&id=1` | 2 PHP articles |
| `http://localhost:8000/index.php?page=article&id=99` | 404 page |
| `http://localhost:8000/index.php?page=hello` | 404 page |

---

## Part D. Check your understanding (10 min)

### D1. Follow one request

URL: `index.php?page=article&id=2`. Fill the blanks:

1. The **______** reads `page=article` and calls `show()`.
2. The **______** reads `id=2` and asks the Service.
3. The **______** returns an `Article` object.
4. The Controller loads the **______** `show.php`.
5. The View prints the title, category and content as **______**.

<details>
<summary>Answers</summary>

1. Router
2. Controller
3. Service (the object is a Model)
4. View
5. HTML

</details>

### D2. Where does this code go?

| Code | Which layer? |
|---|---|
| `array_reverse($articles)` (newest first) | ? |
| `<h1>...</h1>` | ? |
| `$_GET['id']` | ? |
| `'article' => 'show'` | ? |
| `public $title;` | ? |

<details>
<summary>Answers</summary>

Service, View, Controller, Router, Model.

</details>

### D3. Exercises

1. **Easy:** add a 4th article in `BlogService`. Does it appear first?
2. **Easy:** add a category "CSS" and a link in `header.php`.
3. **Medium:** add a page `?page=categories` listing all categories. You need: a Service method, a Controller method, a View, and one `add()` line in `index.php`.

---

## Part E. Common mistakes

| Problem | Fix |
|---|---|
| `Class not found` | You forgot a `require` in `index.php`, or the order is wrong (Models first) |
| `Failed opening required 'Views/...'` | Run `php -S` from inside the `mini-blog` folder |
| `Undefined variable $articles` | The Controller did not create it before loading the View |
| Always 404 | The `page` name in the URL is different from the one in `add()` |

**Bad design (do not do this):**
```php
// HTML in a Service
return '<h1>' . $title . '</h1>';

// Business logic in a View
<?php $articles = array_reverse($articles); ?>

// Service called from a View
<?php $s = new BlogService(); ?>
```

---

## Summary

| Layer | Job | File |
|---|---|---|
| Router | URL → Controller method | `Router.php` |
| Controller | Request → Service → View | `Controllers/ArticleController.php` |
| Service | Business logic | `Services/BlogService.php` |
| Model | Data | `Models/Article.php`, `Models/Category.php` |
| View | HTML | `Views/*.php` |

**Remember:** `Router → Controller → Service → Model`, then the Controller sends the result to the `View`.