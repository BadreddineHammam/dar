# How routing works in this project

## What is a route?

A route is an address that tells the backend which code to run. The HTTP method tells it what kind of action to perform.

This project has two routes:

| Method | Address | What it does |
| --- | --- | --- |
| `GET` | `/domaines` | Returns the list of domains |
| `POST` | `/domaines` | Adds a domain |

The full address used by the app is `http://localhost:8000/backend/api/api.php/domaines`.

## How a request moves through the app

1. The browser sends a request to the address above. The list uses `GET`; the form uses `POST`.
2. `backend/api/api.php` creates the router and registers the domain routes.
3. `backend/api/Router.php` matches the request's method and path.
4. `backend/controllers/DomaineController.php` receives the request and calls the service.
5. The service works with the model/database, and the controller returns JSON to the browser.

## Adding another route

1. Add a method to `DomaineController` for the action you want.
2. Register it in `registerRoutes()`. For example:

   ```php
   $router->get('/domaines/exemple', [$this, 'maNouvelleAction']);
   ```

3. Add `maNouvelleAction()` to the controller and return its result as JSON.
4. Call the new address from JavaScript with `fetch()`.

Use `$router->post(...)` when the browser sends data that changes something. Use `$router->get(...)` when it only asks for data.

If a path does not exist, the router returns `404`. If the path exists but does not support the requested method, it returns `405`.

For compatibility, calling `api.php` without `/domaines` still uses the domains route.
