<?php

declare(strict_types=1);

namespace App\Core;

/**
 * HTTP Response Handler
 *
 * Provides methods for building and sending HTTP responses.
 */
class Response
{
    private int $statusCode = 200;
    private array $headers = [];
    private string $body = '';

    /**
     * Set the HTTP status code
     */
    public function setStatusCode(int $code): self
    {
        $this->statusCode = $code;
        return $this;
    }

    /**
     * Get the status code
     */
    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    /**
     * Set a response header
     */
    public function setHeader(string $name, string $value): self
    {
        $this->headers[$name] = $value;
        return $this;
    }

    /**
     * Set multiple headers
     */
    public function setHeaders(array $headers): self
    {
        foreach ($headers as $name => $value) {
            $this->headers[$name] = $value;
        }
        return $this;
    }

    /**
     * Set the response body
     */
    public function setBody(string $body): self
    {
        $this->body = $body;
        return $this;
    }

    /**
     * Get the response body
     */
    public function getBody(): string
    {
        return $this->body;
    }

    /**
     * Send the response to the client
     */
    public function send(): void
    {
        // Set status code
        http_response_code($this->statusCode);

        // Set headers
        foreach ($this->headers as $name => $value) {
            header("$name: $value");
        }

        // Output body
        echo $this->body;
    }

    /**
     * Create an HTML response
     */
    public static function html(string $content, int $status = 200): self
    {
        $response = new self();
        $response->setStatusCode($status);
        $response->setHeader('Content-Type', 'text/html; charset=utf-8');
        $response->setBody($content);
        return $response;
    }

    /**
     * Create a JSON response
     */
    public static function json(array $data, int $status = 200): self
    {
        $response = new self();
        $response->setStatusCode($status);
        $response->setHeader('Content-Type', 'application/json; charset=utf-8');
        $response->setBody(json_encode($data, JSON_UNESCAPED_UNICODE));
        return $response;
    }

    /**
     * Create a redirect response
     */
    public static function redirect(string $url, int $status = 302): self
    {
        $response = new self();
        $response->setStatusCode($status);
        $response->setHeader('Location', $url);
        return $response;
    }

    /**
     * Create a 404 Not Found response
     */
    public static function notFound(string $message = 'Page not found'): self
    {
        $response = new self();
        $response->setStatusCode(404);
        $response->setHeader('Content-Type', 'text/html; charset=utf-8');

        $html = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Not Found</title>
    <style>
        body {
            background: #141414;
            color: #fff;
            font-family: 'Helvetica Neue', Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container { text-align: center; }
        h1 { font-size: 6rem; margin: 0; color: #e50914; }
        p { font-size: 1.5rem; color: #b3b3b3; }
        a { color: #e50914; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>404</h1>
        <p>{$message}</p>
        <a href="/">Go back home</a>
    </div>
</body>
</html>
HTML;

        $response->setBody($html);
        return $response;
    }

    /**
     * Create a 403 Forbidden response
     */
    public static function forbidden(string $message = 'Access denied'): self
    {
        $response = new self();
        $response->setStatusCode(403);
        $response->setHeader('Content-Type', 'text/html; charset=utf-8');

        $html = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Forbidden</title>
    <style>
        body {
            background: #141414;
            color: #fff;
            font-family: 'Helvetica Neue', Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container { text-align: center; }
        h1 { font-size: 6rem; margin: 0; color: #e50914; }
        p { font-size: 1.5rem; color: #b3b3b3; }
        a { color: #e50914; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>403</h1>
        <p>{$message}</p>
        <a href="/">Go back home</a>
    </div>
</body>
</html>
HTML;

        $response->setBody($html);
        return $response;
    }

    /**
     * Create a 500 Internal Server Error response
     */
    public static function serverError(string $message = 'Internal server error'): self
    {
        $response = new self();
        $response->setStatusCode(500);
        $response->setHeader('Content-Type', 'text/html; charset=utf-8');

        $html = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Server Error</title>
    <style>
        body {
            background: #141414;
            color: #fff;
            font-family: 'Helvetica Neue', Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container { text-align: center; }
        h1 { font-size: 6rem; margin: 0; color: #e50914; }
        p { font-size: 1.5rem; color: #b3b3b3; }
        a { color: #e50914; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>500</h1>
        <p>{$message}</p>
        <a href="/">Go back home</a>
    </div>
</body>
</html>
HTML;

        $response->setBody($html);
        return $response;
    }

    /**
     * Create an API error response
     */
    public static function apiError(string $message, int $status = 400, array $errors = []): self
    {
        $data = [
            'success' => false,
            'message' => $message,
        ];

        if (!empty($errors)) {
            $data['errors'] = $errors;
        }

        return self::json($data, $status);
    }

    /**
     * Create an API success response
     */
    public static function apiSuccess(array $data = [], string $message = 'Success', int $status = 200): self
    {
        return self::json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    /**
     * Set no-cache headers
     */
    public function noCache(): self
    {
        $this->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $this->setHeader('Pragma', 'no-cache');
        $this->setHeader('Expires', 'Thu, 01 Jan 1970 00:00:00 GMT');
        return $this;
    }

    /**
     * Set cache headers
     */
    public function cache(int $seconds): self
    {
        $this->setHeader('Cache-Control', "public, max-age=$seconds");
        $this->setHeader('Expires', gmdate('D, d M Y H:i:s', time() + $seconds) . ' GMT');
        return $this;
    }
}
