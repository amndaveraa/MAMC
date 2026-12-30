<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/** Adds the EN / BM switch and translates interface text using lang/ms-ui.json. */
class TranslatePage
{
    public function handle(Request $request, Closure $next)
    {
        if (in_array($request->query('lang'), ['en', 'ms'], true)) {
            $request->session()->put('lang', $request->query('lang'));
        }

        $response = $next($request);

        if (! $response instanceof Response || ! str_contains((string) $response->getContent(), '</body>')) {
            return $response;
        }

        $html = $response->getContent();
        $lang = $request->session()->get('lang', 'en');

        if ($lang === 'ms') {
            $words = json_decode(file_get_contents(base_path('lang/ms-ui.json')), true);
            $translate = fn (string $text) => $words[preg_replace('/\s+/', ' ', trim(html_entity_decode($text, ENT_QUOTES | ENT_HTML5)))] ?? null;
            // Leave scripts, styles and typed text untouched.
            $parts = preg_split('#(<(?:script|style|textarea)\b.*?</(?:script|style|textarea)>)#is', $html, -1, PREG_SPLIT_DELIM_CAPTURE);

            foreach ($parts as $i => $part) {
                if ($i % 2 === 0) {
                    $parts[$i] = preg_replace_callback('#(?<=>)[^<>]+(?=<)|(?<=placeholder=")[^"]+|(?<=aria-label=")[^"]+#', function ($match) use ($translate) {
                        $new = $translate($match[0]);

                        return $new === null ? $match[0] : str_replace(trim($match[0]), e($new), $match[0]);
                    }, $part);
                }
            }

            $html = implode('', $parts);
        }

        $link = fn (string $code, string $label) => '<a class="btn btn-sm '.($lang === $code ? 'btn-primary' : 'btn-light border').'" href="'.e($request->fullUrlWithQuery(['lang' => $code])).'">'.$label.'</a>';
        $switch = '<div class="btn-group shadow" style="position:fixed;right:16px;bottom:16px;z-index:1080">'.$link('en', 'EN').$link('ms', 'BM').'</div>';

        return $response->setContent(str_replace('</body>', $switch.'</body>', $html));
    }
}
