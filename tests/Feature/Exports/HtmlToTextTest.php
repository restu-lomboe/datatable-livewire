<?php

use Developerawam\LivewireDatatable\Exports\HtmlToText;
use Illuminate\Contracts\Support\Htmlable;

it('returns non-string values unchanged', function () {
    expect(HtmlToText::convert(null))->toBeNull()
        ->and(HtmlToText::convert(123))->toBe(123)
        ->and(HtmlToText::convert(['a']))->toBe(['a'])
        ->and(HtmlToText::convert(''))->toBe('');
});

it('converts htmlable objects to text', function () {
    $htmlable = new class implements Htmlable
    {
        public function toHtml(): string
        {
            return '<p>Hello <strong>World</strong></p>';
        }
    };

    expect(HtmlToText::convert($htmlable))->toBe('Hello World');
});

it('decodes entities and non-breaking spaces in plain strings', function () {
    expect(HtmlToText::convert('Tom &amp; Jerry&nbsp;!'))->toBe('Tom & Jerry !');
});

it('strips markup while preserving word separation and removing scripts and styles', function () {
    $html = '<style>.x{color:red}</style><script>alert("x")</script>'
        .'<div>First<br/>Second<hr>Third</div>'
        .'<p>One&amp;Two</p><p>Next <em>item</em></p>'
        .'<ul><li>Alpha</li><li>Beta</li></ul>';

    expect(HtmlToText::convert($html))->toBe('First Second Third One&Two Next item Alpha Beta');
});

it('returns an empty string when the html has no visible content', function () {
    expect(HtmlToText::convert('<div><span></span></div>'))->toBe('');
});
