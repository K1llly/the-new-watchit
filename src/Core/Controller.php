<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Base Controller
 *
 * Provides common functionality for all controllers.
 */
abstract class Controller
{
    protected View $view;
    protected Session $session;
    protected ?array $currentUser = null;

    public function __construct()
    {
        $this->view = new View();
        $this->session = Session::getInstance();
        $this->currentUser = $this->session->user();

        // Share common data with views
        $this->view->share('currentUser', $this->currentUser);
        $this->view->share('csrfToken', $this->session->getCsrfToken());
    }

    /**
     * Render a view with the main layout
     */
    protected function render(string $template, array $data = [], string $layout = 'main'): Response
    {
        $data['flashMessages'] = $this->session->getFlashMessages();

        $content = $this->view->render($template, $data);
        $html = $this->view->renderLayout($layout, array_merge($data, ['content' => $content]));

        return Response::html($html);
    }

    /**
     * Render a view without layout (for partials/AJAX)
     */
    protected function renderPartial(string $template, array $data = []): Response
    {
        $content = $this->view->render($template, $data);
        return Response::html($content);
    }

    /**
     * Return a JSON response
     */
    protected function json(array $data, int $status = 200): Response
    {
        return Response::json($data, $status);
    }

    /**
     * Return a success JSON response
     */
    protected function jsonSuccess(array $data = [], string $message = 'Success'): Response
    {
        return Response::apiSuccess($data, $message);
    }

    /**
     * Return an error JSON response
     */
    protected function jsonError(string $message, int $status = 400, array $errors = []): Response
    {
        return Response::apiError($message, $status, $errors);
    }

    /**
     * Redirect to a URL
     */
    protected function redirect(string $url, array $flash = []): Response
    {
        foreach ($flash as $key => $message) {
            $this->session->flash($key, $message);
        }
        return Response::redirect($url);
    }

    /**
     * Redirect back to the previous page
     */
    protected function back(array $flash = []): Response
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        return $this->redirect($referer, $flash);
    }

    /**
     * Require the user to be authenticated
     */
    protected function requireAuth(): void
    {
        if (!$this->currentUser) {
            $this->session->setIntendedUrl($_SERVER['REQUEST_URI'] ?? '/');
            $this->session->flash('error', 'Please log in to continue.');
            Response::redirect('/login')->send();
            exit;
        }
    }

    /**
     * Require the user to be an admin
     */
    protected function requireAdmin(): void
    {
        $this->requireAuth();

        $isAdmin = ($this->currentUser['is_admin'] ?? false) || ($this->currentUser['role'] ?? '') === 'admin';
        if (!$isAdmin) {
            Response::forbidden('You do not have permission to access this page.')->send();
            exit;
        }
    }

    /**
     * Require the user to be a guest (not logged in)
     */
    protected function requireGuest(): void
    {
        if ($this->currentUser) {
            Response::redirect('/')->send();
            exit;
        }
    }

    /**
     * Validate CSRF token
     */
    protected function validateCsrf(Request $request): bool
    {
        if (!$request->validateCsrf($this->session)) {
            return false;
        }
        return true;
    }

    /**
     * Require valid CSRF token
     */
    protected function requireCsrf(Request $request): void
    {
        if (!$this->validateCsrf($request)) {
            if ($request->wantsJson()) {
                Response::apiError('Invalid security token. Please refresh the page.', 403)->send();
            } else {
                $this->session->flash('error', 'Invalid security token. Please try again.');
                Response::redirect($_SERVER['HTTP_REFERER'] ?? '/')->send();
            }
            exit;
        }
    }

    /**
     * Validate request data
     */
    protected function validate(array $data, array $rules): array
    {
        $errors = [];

        foreach ($rules as $field => $fieldRules) {
            $value = $data[$field] ?? null;
            $fieldRules = is_string($fieldRules) ? explode('|', $fieldRules) : $fieldRules;

            foreach ($fieldRules as $rule) {
                $params = [];
                if (str_contains($rule, ':')) {
                    [$rule, $paramStr] = explode(':', $rule, 2);
                    $params = explode(',', $paramStr);
                }

                $error = $this->validateRule($field, $value, $rule, $params, $data);
                if ($error) {
                    $errors[$field] = $error;
                    break; // Stop on first error for this field
                }
            }
        }

        return $errors;
    }

    /**
     * Validate a single rule
     */
    private function validateRule(string $field, mixed $value, string $rule, array $params, array $data): ?string
    {
        $fieldName = ucfirst(str_replace('_', ' ', $field));

        switch ($rule) {
            case 'required':
                if ($value === null || $value === '' || $value === []) {
                    return "$fieldName is required.";
                }
                break;

            case 'email':
                if ($value && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    return "$fieldName must be a valid email address.";
                }
                break;

            case 'min':
                $min = (int)($params[0] ?? 0);
                if (is_string($value) && mb_strlen($value) < $min) {
                    return "$fieldName must be at least $min characters.";
                }
                if (is_numeric($value) && $value < $min) {
                    return "$fieldName must be at least $min.";
                }
                break;

            case 'max':
                $max = (int)($params[0] ?? 0);
                if (is_string($value) && mb_strlen($value) > $max) {
                    return "$fieldName must not exceed $max characters.";
                }
                if (is_numeric($value) && $value > $max) {
                    return "$fieldName must not exceed $max.";
                }
                break;

            case 'confirmed':
                $confirmField = $field . '_confirmation';
                if ($value !== ($data[$confirmField] ?? null)) {
                    return "$fieldName confirmation does not match.";
                }
                break;

            case 'alpha':
                if ($value && !ctype_alpha($value)) {
                    return "$fieldName must contain only letters.";
                }
                break;

            case 'alphanumeric':
                if ($value && !ctype_alnum($value)) {
                    return "$fieldName must contain only letters and numbers.";
                }
                break;

            case 'alpha_dash':
                if ($value && !preg_match('/^[a-zA-Z0-9_-]+$/', $value)) {
                    return "$fieldName must contain only letters, numbers, dashes, and underscores.";
                }
                break;

            case 'numeric':
                if ($value && !is_numeric($value)) {
                    return "$fieldName must be a number.";
                }
                break;

            case 'integer':
                if ($value && !filter_var($value, FILTER_VALIDATE_INT)) {
                    return "$fieldName must be an integer.";
                }
                break;

            case 'url':
                if ($value && !filter_var($value, FILTER_VALIDATE_URL)) {
                    return "$fieldName must be a valid URL.";
                }
                break;

            case 'in':
                if ($value && !in_array($value, $params)) {
                    return "$fieldName must be one of: " . implode(', ', $params) . ".";
                }
                break;

            case 'regex':
                $pattern = $params[0] ?? '';
                if ($value && !preg_match($pattern, $value)) {
                    return "$fieldName format is invalid.";
                }
                break;

            case 'password':
                if ($value) {
                    if (strlen($value) < 8) {
                        return "$fieldName must be at least 8 characters.";
                    }
                    if (!preg_match('/[A-Z]/', $value)) {
                        return "$fieldName must contain at least one uppercase letter.";
                    }
                    if (!preg_match('/[a-z]/', $value)) {
                        return "$fieldName must contain at least one lowercase letter.";
                    }
                    if (!preg_match('/[0-9]/', $value)) {
                        return "$fieldName must contain at least one number.";
                    }
                }
                break;
        }

        return null;
    }

    /**
     * Get validated data or return error response
     */
    protected function validateOrFail(Request $request, array $rules): array
    {
        $data = $request->all();
        $errors = $this->validate($data, $rules);

        if (!empty($errors)) {
            if ($request->wantsJson()) {
                Response::apiError('Validation failed.', 422, $errors)->send();
            } else {
                $this->session->flash('errors', $errors);
                $this->session->flash('old', $data);
                Response::redirect($_SERVER['HTTP_REFERER'] ?? '/')->send();
            }
            exit;
        }

        return $data;
    }

    /**
     * Get old input value (for form repopulation)
     */
    protected function old(string $key, mixed $default = ''): mixed
    {
        $old = $this->session->getFlash('old', []);
        return $old[$key] ?? $default;
    }

    /**
     * Attach user ratings to movies array
     * Adds 'user_rating' field to each movie if the user has rated it
     */
    protected function attachUserRatings(array $movies): array
    {
        if (!$this->currentUser || empty($movies)) {
            return $movies;
        }

        $movieIds = array_column($movies, 'id');
        if (empty($movieIds)) {
            return $movies;
        }

        $db = Database::getInstance();
        $ratings = $db->query(
            "SELECT movie_id, rating FROM ratings
             WHERE user_id = :user_id AND movie_id IN (" . implode(',', $movieIds) . ")",
            ['user_id' => $this->currentUser['id']]
        );

        // Create lookup map
        $ratingsMap = [];
        foreach ($ratings as $rating) {
            $ratingsMap[$rating['movie_id']] = $rating['rating'];
        }

        // Attach ratings to movies
        foreach ($movies as &$movie) {
            if (isset($ratingsMap[$movie['id']])) {
                $movie['user_rating'] = $ratingsMap[$movie['id']];
            }
        }

        return $movies;
    }
}
