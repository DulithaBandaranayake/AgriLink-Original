<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\RedirectResponse;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        // Use the parent register for default behaviour
        parent::register();
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Throwable  $e
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function render($request, Throwable $e)
    {
        if ($e instanceof PostTooLargeException) {
            // Redirect back with a friendly validation error so users know what to do
            // Keep old input where possible
            return back()
                ->withInput($request->except([]))
                ->withErrors(['files' => 'Uploaded files are too large. Please reduce file sizes or upload fewer documents. (Server limits may apply)']);
        }

        return parent::render($request, $e);
    }
}
