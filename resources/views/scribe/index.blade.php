<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>unicredit API Documentation</title>

    <link href="https://fonts.googleapis.com/css?family=Open+Sans&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.style.css") }}" media="screen">
    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.print.css") }}" media="print">

    <script src="https://cdn.jsdelivr.net/npm/lodash@4.17.10/lodash.min.js"></script>

    <link rel="stylesheet"
          href="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/styles/obsidian.min.css">
    <script src="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/highlight.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jets/0.14.1/jets.min.js"></script>

    <style id="language-style">
        /* starts out as display none and is replaced with js later  */
                    body .content .javascript-example code { display: none; }
                    body .content .php-example code { display: none; }
                    body .content .bash-example code { display: none; }
            </style>

    <script>
        var tryItOutBaseUrl = "http://localhost";
        var useCsrf = Boolean();
        var csrfUrl = "/sanctum/csrf-cookie";
    </script>
    <script src="{{ asset("/vendor/scribe/js/tryitout-5.3.0.js") }}"></script>

    <script src="{{ asset("/vendor/scribe/js/theme-default-5.3.0.js") }}"></script>

</head>

<body data-languages="[&quot;javascript&quot;,&quot;php&quot;,&quot;bash&quot;]">

<a href="#" id="nav-button">
    <span>
        MENU
        <img src="{{ asset("/vendor/scribe/images/navbar.png") }}" alt="navbar-image"/>
    </span>
</a>
<div class="tocify-wrapper">
    
            <div class="lang-selector">
                                            <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                                            <button type="button" class="lang-button" data-language-name="php">php</button>
                                            <button type="button" class="lang-button" data-language-name="bash">bash</button>
                    </div>
    
    <div class="search">
        <input type="text" class="search" id="input-search" placeholder="Search">
    </div>

    <div id="toc">
                    <ul id="tocify-header-introduction" class="tocify-header">
                <li class="tocify-item level-1" data-unique="introduction">
                    <a href="#introduction">Introduction</a>
                </li>
                            </ul>
                    <ul id="tocify-header-authenticating-requests" class="tocify-header">
                <li class="tocify-item level-1" data-unique="authenticating-requests">
                    <a href="#authenticating-requests">Authenticating requests</a>
                </li>
                            </ul>
                    <ul id="tocify-header-endpoints" class="tocify-header">
                <li class="tocify-item level-1" data-unique="endpoints">
                    <a href="#endpoints">Endpoints</a>
                </li>
                                    <ul id="tocify-subheader-endpoints" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="endpoints-GETapi-page-tree">
                                <a href="#endpoints-GETapi-page-tree">GET api/page-tree</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-page-tree-move">
                                <a href="#endpoints-POSTapi-page-tree-move">POST api/page-tree/move</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v1-news">
                                <a href="#endpoints-GETapi-v1-news">Список новостей</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v1-news-tags">
                                <a href="#endpoints-GETapi-v1-news-tags">Список тегов для новостей</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v1-coins--uuid--modal">
                                <a href="#endpoints-GETapi-v1-coins--uuid--modal">Монеты: информация для модального окна</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v1-exchange-rates-index">
                                <a href="#endpoints-GETapi-v1-exchange-rates-index">Получает список пар валют по типу</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v1-exchange-rates-chart">
                                <a href="#endpoints-GETapi-v1-exchange-rates-chart">Получает цены по паре валют сгрппированые по дням</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v1-exchange-rates-index-csv">
                                <a href="#endpoints-GETapi-v1-exchange-rates-index-csv">(CSV) Скачивает список пар валют по типу</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v1-exchange-rates-index-xlsx">
                                <a href="#endpoints-GETapi-v1-exchange-rates-index-xlsx">(XLSX) Скачивает список пар валют по типу, формат</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v1-exchange-rates-chart-csv">
                                <a href="#endpoints-GETapi-v1-exchange-rates-chart-csv">(CSV) Скачивает цены по паре валют сгруппированые по дням</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v1-exchange-rates-chart-xlsx">
                                <a href="#endpoints-GETapi-v1-exchange-rates-chart-xlsx">(XLSX) Скачивает цены по паре валют сгруппированые по дням</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v1-atm-office-filter">
                                <a href="#endpoints-GETapi-v1-atm-office-filter">[Atm offices] Получает фильтры для каждого из типов</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-v1-atm-office-by-filter">
                                <a href="#endpoints-POSTapi-v1-atm-office-by-filter">[Atm offices] Получает точки на карте с доп инфой</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v1-atm-office--uuid-">
                                <a href="#endpoints-GETapi-v1-atm-office--uuid-">[Atm offices] Получает детальную информацию точки</a>
                            </li>
                                                                        </ul>
                            </ul>
            </div>

    <ul class="toc-footer" id="toc-footer">
                    <li style="padding-bottom: 5px;"><a href="{{ route("scribe.postman") }}">View Postman collection</a></li>
                            <li style="padding-bottom: 5px;"><a href="{{ route("scribe.openapi") }}">View OpenAPI spec</a></li>
                <li><a href="http://github.com/knuckleswtf/scribe">Documentation powered by Scribe ✍</a></li>
    </ul>

    <ul class="toc-footer" id="last-updated">
        <li>Last updated: August 6, 2025</li>
    </ul>
</div>

<div class="page-wrapper">
    <div class="dark-box"></div>
    <div class="content">
        <h1 id="introduction">Introduction</h1>
<aside>
    <strong>Base URL</strong>: <code>http://localhost</code>
</aside>
<pre><code>This documentation aims to provide all the information you need to work with our API.

&lt;aside&gt;As you scroll, you'll see code examples for working with the API in different programming languages in the dark area to the right (or as part of the content on mobile).
You can switch the language used with the tabs at the top right (or from the nav menu at the top left on mobile).&lt;/aside&gt;</code></pre>

        <h1 id="authenticating-requests">Authenticating requests</h1>
<p>This API is not authenticated.</p>

        <h1 id="endpoints">Endpoints</h1>

    

                                <h2 id="endpoints-GETapi-page-tree">GET api/page-tree</h2>

<p>
</p>



<span id="example-requests-GETapi-page-tree">
<blockquote>Example request:</blockquote>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/page-tree"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/page-tree';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/page-tree" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>

</span>

<span id="example-responses-GETapi-page-tree">
            <blockquote>
            <p>Example response (403):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-page-tree" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-page-tree"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-page-tree"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-page-tree" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-page-tree">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-page-tree" data-method="GET"
      data-path="api/page-tree"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-page-tree', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-page-tree"
                    onclick="tryItOut('GETapi-page-tree');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-page-tree"
                    onclick="cancelTryOut('GETapi-page-tree');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-page-tree"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/page-tree</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-page-tree"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-page-tree"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTapi-page-tree-move">POST api/page-tree/move</h2>

<p>
</p>



<span id="example-requests-POSTapi-page-tree-move">
<blockquote>Example request:</blockquote>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/page-tree/move"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "id": "6ff8f7f6-1eb3-3525-be4a-3932c805afed",
    "parent_id": "6b72fe4a-5b40-307c-bc24-f79acf9a1bb9"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/page-tree/move';
$response = $client-&gt;post(
    $url,
    [
        'headers' =&gt; [
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
        'json' =&gt; [
            'id' =&gt; '6ff8f7f6-1eb3-3525-be4a-3932c805afed',
            'parent_id' =&gt; '6b72fe4a-5b40-307c-bc24-f79acf9a1bb9',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/page-tree/move" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"id\": \"6ff8f7f6-1eb3-3525-be4a-3932c805afed\",
    \"parent_id\": \"6b72fe4a-5b40-307c-bc24-f79acf9a1bb9\"
}"
</code></pre></div>

</span>

<span id="example-responses-POSTapi-page-tree-move">
</span>
<span id="execution-results-POSTapi-page-tree-move" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-page-tree-move"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-page-tree-move"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-page-tree-move" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-page-tree-move">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-page-tree-move" data-method="POST"
      data-path="api/page-tree/move"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-page-tree-move', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-page-tree-move"
                    onclick="tryItOut('POSTapi-page-tree-move');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-page-tree-move"
                    onclick="cancelTryOut('POSTapi-page-tree-move');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-page-tree-move"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/page-tree/move</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-page-tree-move"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-page-tree-move"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="POSTapi-page-tree-move"
               value="6ff8f7f6-1eb3-3525-be4a-3932c805afed"
               data-component="body">
    <br>
<p>validation.uuid. Example: <code>6ff8f7f6-1eb3-3525-be4a-3932c805afed</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>parent_id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="parent_id"                data-endpoint="POSTapi-page-tree-move"
               value="6b72fe4a-5b40-307c-bc24-f79acf9a1bb9"
               data-component="body">
    <br>
<p>validation.uuid. Example: <code>6b72fe4a-5b40-307c-bc24-f79acf9a1bb9</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-v1-news">Список новостей</h2>

<p>
</p>

<p>Заголовки locale и X-CSRF-TOKEN необходимо передавать всегда, найти их можно в <head> страницы</p>

<span id="example-requests-GETapi-v1-news">
<blockquote>Example request:</blockquote>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/news"
);

const headers = {
    "locale": "ru",
    "X-CSRF-TOKEN": "qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "active": false,
    "title": "architecto",
    "tags": [
        "a4855dc5-0acb-33c3-b921-f4291f719ca0"
    ],
    "with_attachments": false,
    "date_from": "2025-08-06",
    "date_to": "2025-08-06",
    "per_page": 16,
    "page": 16
};

fetch(url, {
    method: "GET",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/v1/news';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'locale' =&gt; 'ru',
            'X-CSRF-TOKEN' =&gt; 'qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
        'json' =&gt; [
            'active' =&gt; false,
            'title' =&gt; 'architecto',
            'tags' =&gt; [
                'a4855dc5-0acb-33c3-b921-f4291f719ca0',
            ],
            'with_attachments' =&gt; false,
            'date_from' =&gt; '2025-08-06',
            'date_to' =&gt; '2025-08-06',
            'per_page' =&gt; 16,
            'page' =&gt; 16,
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/v1/news" \
    --header "locale: ru" \
    --header "X-CSRF-TOKEN: qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"active\": false,
    \"title\": \"architecto\",
    \"tags\": [
        \"a4855dc5-0acb-33c3-b921-f4291f719ca0\"
    ],
    \"with_attachments\": false,
    \"date_from\": \"2025-08-06\",
    \"date_to\": \"2025-08-06\",
    \"per_page\": 16,
    \"page\": 16
}"
</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-news">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: [
        {
            &quot;title&quot;: &quot;Страхование &laquo;Лучшее &mdash; детям!&raquo;&quot;,
            &quot;tags&quot;: [
                {
                    &quot;id&quot;: &quot;9e664eb2-fbc3-4827-9cc7-455f79b7c294&quot;,
                    &quot;title&quot;: &quot;Продукты банка&quot;,
                    &quot;color&quot;: &quot;tag_green&quot;
                }
            ],
            &quot;date&quot;: &quot;08.09.2024&quot;,
            &quot;link&quot;: &quot;/ru/o-nas/novosti/strahovanie-luchshee-detyam&quot;
        },
        {
            &quot;title&quot;: &quot;График работы филиалов, дополнительных офисов и Информационного центра ЮниКредит Банка с 28 декабря 2024 г. по 8 января 2025 г.&quot;,
            &quot;tags&quot;: [
                {
                    &quot;id&quot;: &quot;9e6e1778-8139-46af-be2f-5f8c889c4480&quot;,
                    &quot;title&quot;: &quot;Уведомление&quot;,
                    &quot;color&quot;: &quot;tag_red&quot;
                }
            ],
            &quot;date&quot;: &quot;03.03.2025&quot;,
            &quot;link&quot;: &quot;/ru/o-nas/novosti/grafik-raboty-filialov-dopolnitel-nyh-ofisov-i-informatsionnogo-tsentra-yunikredit-banka-s-28-dekabrya-2024-g-po-8-yanvarya-2025-g&quot;
        }
    ],
    &quot;links&quot;: {
        &quot;first&quot;: &quot;/api/v1/news?page=1&quot;,
        &quot;last&quot;: &quot;/api/v1/news?page=3&quot;,
        &quot;prev&quot;: null,
        &quot;next&quot;: &quot;/api/v1/news?page=2&quot;
    },
    &quot;meta&quot;: {
        &quot;current_page&quot;: 1,
        &quot;from&quot;: 1,
        &quot;last_page&quot;: 3,
        &quot;links&quot;: [
            {
                &quot;url&quot;: null,
                &quot;label&quot;: &quot;pagination.previous&quot;,
                &quot;active&quot;: false
            },
            {
                &quot;url&quot;: &quot;/api/v1/news?page=1&quot;,
                &quot;label&quot;: &quot;1&quot;,
                &quot;active&quot;: true
            },
            {
                &quot;url&quot;: &quot;/api/v1/news?page=2&quot;,
                &quot;label&quot;: &quot;2&quot;,
                &quot;active&quot;: false
            },
            {
                &quot;url&quot;: &quot;/api/v1/news?page=3&quot;,
                &quot;label&quot;: &quot;3&quot;,
                &quot;active&quot;: false
            },
            {
                &quot;url&quot;: &quot;/api/v1/news?page=2&quot;,
                &quot;label&quot;: &quot;pagination.next&quot;,
                &quot;active&quot;: false
            }
        ],
        &quot;path&quot;: &quot;/api/v1/news&quot;,
        &quot;per_page&quot;: 2,
        &quot;to&quot;: 2,
        &quot;total&quot;: 6
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-news" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-news"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-news"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-news" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-news">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-news" data-method="GET"
      data-path="api/v1/news"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-news', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-news"
                    onclick="tryItOut('GETapi-v1-news');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-news"
                    onclick="cancelTryOut('GETapi-v1-news');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-news"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/news</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>locale</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="locale"                data-endpoint="GETapi-v1-news"
               value="ru"
               data-component="header">
    <br>
<p>Example: <code>ru</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-CSRF-TOKEN</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-CSRF-TOKEN"                data-endpoint="GETapi-v1-news"
               value="qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1"
               data-component="header">
    <br>
<p>Example: <code>qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-news"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-news"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="title"                data-endpoint="GETapi-v1-news"
               value="Страхование"
               data-component="url">
    <br>
<p>Заголовок (поиск) Example: <code>Страхование</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>tags</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="tags"                data-endpoint="GETapi-v1-news"
               value="["9e664eb2-fbc3-4827-9cc7-455f79b7c294", "9e6e1778-8139-46af-be2f-5f8c889c4480"]"
               data-component="url">
    <br>
<p>Теги Example: <code>["9e664eb2-fbc3-4827-9cc7-455f79b7c294", "9e6e1778-8139-46af-be2f-5f8c889c4480"]</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>date_from</code></b>&nbsp;&nbsp;
<small>date</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="date_from"                data-endpoint="GETapi-v1-news"
               value="2025-03-06"
               data-component="url">
    <br>
<p>Дата от Example: <code>2025-03-06</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>date_to</code></b>&nbsp;&nbsp;
<small>date</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="date_to"                data-endpoint="GETapi-v1-news"
               value="2025-03-08"
               data-component="url">
    <br>
<p>Дата до Example: <code>2025-03-08</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>per_page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="per_page"                data-endpoint="GETapi-v1-news"
               value="15"
               data-component="url">
    <br>
<p>Количество элементов на странице Example: <code>15</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="page"                data-endpoint="GETapi-v1-news"
               value="1"
               data-component="url">
    <br>
<p>Номер страницы Example: <code>1</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>active</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
                <label data-endpoint="GETapi-v1-news" style="display: none">
            <input type="radio" name="active"
                   value="1"
                   data-endpoint="GETapi-v1-news"
                   data-component="url"             >
            <code>true</code>
        </label>
        <label data-endpoint="GETapi-v1-news" style="display: none">
            <input type="radio" name="active"
                   value="0"
                   data-endpoint="GETapi-v1-news"
                   data-component="url"             >
            <code>false</code>
        </label>
    <br>
<p>Активность Example: <code>true</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>with_attachments</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
                <label data-endpoint="GETapi-v1-news" style="display: none">
            <input type="radio" name="with_attachments"
                   value="1"
                   data-endpoint="GETapi-v1-news"
                   data-component="url"             >
            <code>true</code>
        </label>
        <label data-endpoint="GETapi-v1-news" style="display: none">
            <input type="radio" name="with_attachments"
                   value="0"
                   data-endpoint="GETapi-v1-news"
                   data-component="url"             >
            <code>false</code>
        </label>
    <br>
<p>С изображениями? Example: <code>false</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>active</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
                <label data-endpoint="GETapi-v1-news" style="display: none">
            <input type="radio" name="active"
                   value="true"
                   data-endpoint="GETapi-v1-news"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="GETapi-v1-news" style="display: none">
            <input type="radio" name="active"
                   value="false"
                   data-endpoint="GETapi-v1-news"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="title"                data-endpoint="GETapi-v1-news"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tags</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="tags[0]"                data-endpoint="GETapi-v1-news"
               data-component="body">
        <input type="text" style="display: none"
               name="tags[1]"                data-endpoint="GETapi-v1-news"
               data-component="body">
    <br>
<p>validation.uuid.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>with_attachments</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
                <label data-endpoint="GETapi-v1-news" style="display: none">
            <input type="radio" name="with_attachments"
                   value="true"
                   data-endpoint="GETapi-v1-news"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="GETapi-v1-news" style="display: none">
            <input type="radio" name="with_attachments"
                   value="false"
                   data-endpoint="GETapi-v1-news"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>date_from</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="date_from"                data-endpoint="GETapi-v1-news"
               value="2025-08-06"
               data-component="body">
    <br>
<p>validation.date Must be a valid date in the format <code>Y-m-d</code>. Example: <code>2025-08-06</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>date_to</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="date_to"                data-endpoint="GETapi-v1-news"
               value="2025-08-06"
               data-component="body">
    <br>
<p>validation.date Must be a valid date in the format <code>Y-m-d</code>. Example: <code>2025-08-06</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>per_page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="per_page"                data-endpoint="GETapi-v1-news"
               value="16"
               data-component="body">
    <br>
<p>Example: <code>16</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="number" style="display: none"
               step="any"               name="page"                data-endpoint="GETapi-v1-news"
               value="16"
               data-component="body">
    <br>
<p>Example: <code>16</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-v1-news-tags">Список тегов для новостей</h2>

<p>
</p>

<p>Заголовки locale и X-CSRF-TOKEN необходимо передавать всегда, найти их можно в <head> страницы</p>

<span id="example-requests-GETapi-v1-news-tags">
<blockquote>Example request:</blockquote>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/news-tags"
);

const headers = {
    "locale": "ru",
    "X-CSRF-TOKEN": "qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/v1/news-tags';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'locale' =&gt; 'ru',
            'X-CSRF-TOKEN' =&gt; 'qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/v1/news-tags" \
    --header "locale: ru" \
    --header "X-CSRF-TOKEN: qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-news-tags">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: [
        {
            &quot;id&quot;: &quot;9e664eb2-fbc3-4827-9cc7-455f79b7c294&quot;,
            &quot;title&quot;: &quot;Продукты банка&quot;,
            &quot;color&quot;: &quot;tag_green&quot;
        },
        {
            &quot;id&quot;: &quot;9e6e1778-8139-46af-be2f-5f8c889c4480&quot;,
            &quot;title&quot;: &quot;Уведомление&quot;,
            &quot;color&quot;: &quot;tag_red&quot;
        }
    ]
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-news-tags" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-news-tags"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-news-tags"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-news-tags" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-news-tags">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-news-tags" data-method="GET"
      data-path="api/v1/news-tags"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-news-tags', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-news-tags"
                    onclick="tryItOut('GETapi-v1-news-tags');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-news-tags"
                    onclick="cancelTryOut('GETapi-v1-news-tags');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-news-tags"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/news-tags</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>locale</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="locale"                data-endpoint="GETapi-v1-news-tags"
               value="ru"
               data-component="header">
    <br>
<p>Example: <code>ru</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-CSRF-TOKEN</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-CSRF-TOKEN"                data-endpoint="GETapi-v1-news-tags"
               value="qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1"
               data-component="header">
    <br>
<p>Example: <code>qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-news-tags"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-news-tags"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-v1-coins--uuid--modal">Монеты: информация для модального окна</h2>

<p>
</p>

<p>Заголовки locale и X-CSRF-TOKEN необходимо передавать всегда, найти их можно в <head> страницы</p>

<span id="example-requests-GETapi-v1-coins--uuid--modal">
<blockquote>Example request:</blockquote>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/coins/9f179aeb-ecca-6a80-c509-f6ef20bc526a/modal"
);

const headers = {
    "locale": "ru",
    "X-CSRF-TOKEN": "qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/v1/coins/9f179aeb-ecca-6a80-c509-f6ef20bc526a/modal';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'locale' =&gt; 'ru',
            'X-CSRF-TOKEN' =&gt; 'qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/v1/coins/9f179aeb-ecca-6a80-c509-f6ef20bc526a/modal" \
    --header "locale: ru" \
    --header "X-CSRF-TOKEN: qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-coins--uuid--modal">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: {
        &quot;title&quot;: &quot;Январь &mdash; гексаграмм&quot;,
        &quot;content&quot;: {
            &quot;time&quot;: 1744968401856,
            &quot;blocks&quot;: [
                {
                    &quot;id&quot;: &quot;9Psx8fKuxd&quot;,
                    &quot;type&quot;: &quot;paragraph&quot;,
                    &quot;data&quot;: {
                        &quot;text&quot;: &quot;&lt;b&gt;Византийская империя. Констант II (641&ndash;668). 654&ndash;659&amp;nbsp;гг. &amp;lt;br&amp;gt;&lt;/b&gt;&lt;b&gt;Гексаграмм. Серебро. ГМИИ. №&amp;nbsp;232178. &amp;lt;br&amp;gt;&lt;/b&gt;&lt;b&gt;Лицевая сторона&amp;nbsp;&mdash; бюсты Константа II (слева) и&amp;nbsp;Константина IV впрямь.&lt;/b&gt;&quot;
                    }
                },
                {
                    &quot;id&quot;: &quot;z7FlgdG4KB&quot;,
                    &quot;type&quot;: &quot;paragraph&quot;,
                    &quot;data&quot;: {
                        &quot;text&quot;: &quot;Гексаграмм (греч. &epsilon;&xi;&alpha;&gamma;&rho;&alpha;&mu;&mu;&omicron;&nu;) &mdash; серебряная византийская монета, введённая императором Ираклием в&amp;nbsp;615&amp;nbsp;г.&quot;
                    }
                },
                {
                    &quot;id&quot;: &quot;jBOFvyuUG7&quot;,
                    &quot;type&quot;: &quot;paragraph&quot;,
                    &quot;data&quot;: {
                        &quot;text&quot;: &quot;Ранее серебро не&amp;nbsp;играло важной роли в&amp;nbsp;византийской экономике, которая базировалась на&amp;nbsp;обращении золотых и&amp;nbsp;бронзовых монет. Однако длительная борьба Византии с&amp;nbsp;персами, которую вёл&amp;nbsp;Ираклий, потребовала напряжения всех государственных ресурсов и&amp;nbsp;введения нового серебряного номинала.&quot;
                    }
                },
                {
                    &quot;id&quot;: &quot;o8TzlMsiZ6&quot;,
                    &quot;type&quot;: &quot;paragraph&quot;,
                    &quot;data&quot;: {
                        &quot;text&quot;: &quot;Эти&amp;nbsp;монеты чеканились из&amp;nbsp;конфискованной церковной утвари, и&amp;nbsp;их&amp;nbsp;название, которое переводится как&amp;nbsp;&laquo;монета весом в&amp;nbsp;шесть граммов&raquo;, напрямую связано с&amp;nbsp;их&amp;nbsp;весом. Он&amp;nbsp;составлял около&amp;nbsp;6,80&amp;nbsp;гр., что&amp;nbsp;было равно шести римским скрупулам или&amp;nbsp;греческим граммам.&quot;
                    }
                },
                {
                    &quot;id&quot;: &quot;YPSiPdZgNK&quot;,
                    &quot;type&quot;: &quot;paragraph&quot;,
                    &quot;data&quot;: {
                        &quot;text&quot;: &quot;Лицевую сторону гексаграмма занимали изображения византийских императоров, на&amp;nbsp;оборотной стороне был&amp;nbsp;изображён Голгофский крест, сопровождаемый латинской легендой &laquo;Господи, помоги римлянам&raquo;, наглядно отражавшей то&amp;nbsp;отчаянное положение, в&amp;nbsp;котором оказалась Византия из-за&amp;nbsp;войны с&amp;nbsp;персами.&quot;
                    }
                },
                {
                    &quot;id&quot;: &quot;Im5B4WIWwM&quot;,
                    &quot;type&quot;: &quot;paragraph&quot;,
                    &quot;data&quot;: {
                        &quot;text&quot;: &quot;Изменение соотношения стоимости золота и&amp;nbsp;серебра постепенно привело к&amp;nbsp;тому, что&amp;nbsp;чеканка этих монет стала невыгодна для&amp;nbsp;казны, и&amp;nbsp;к&amp;nbsp;концу VII&amp;nbsp;в. гексаграммы выходят из&amp;nbsp;обращения на&amp;nbsp;рынке Византийской империи.&quot;
                    }
                }
            ],
            &quot;version&quot;: &quot;2.31.0-rc.7&quot;
        },
        &quot;preview_picture&quot;: {
            &quot;XXL&quot;: {
                &quot;url&quot;: &quot;http://localhost/storage/2025/04/18/b1b0435255dceaf2ddaf9ae513fec28d59263c1e.webp&quot;,
                &quot;alt&quot;: null,
                &quot;description&quot;: null,
                &quot;original_name&quot;: &quot;card-news-history-coins-1-xxl.webp&quot;,
                &quot;extension&quot;: &quot;webp&quot;,
                &quot;size&quot;: 69454
            },
            &quot;LG&quot;: {
                &quot;url&quot;: &quot;http://localhost/storage/2025/04/18/cc813bcee2451667b3a8340e0450f5131dc89f66.webp&quot;,
                &quot;alt&quot;: null,
                &quot;description&quot;: null,
                &quot;original_name&quot;: &quot;card-news-history-coins-1-lg.webp&quot;,
                &quot;extension&quot;: &quot;webp&quot;,
                &quot;size&quot;: 37390
            },
            &quot;XS&quot;: {
                &quot;url&quot;: &quot;http://localhost/storage/2025/04/18/71032d94f3c09b87aee33e032b8b47602bf053ba.webp&quot;,
                &quot;alt&quot;: null,
                &quot;description&quot;: null,
                &quot;original_name&quot;: &quot;card-news-history-coins-1-xs.webp&quot;,
                &quot;extension&quot;: &quot;webp&quot;,
                &quot;size&quot;: 32650
            }
        },
        &quot;detail_picture&quot;: {
            &quot;XXL&quot;: {
                &quot;url&quot;: &quot;http://localhost/storage/2025/04/18/0a435481729e90525a319562eb5ef3f4df106dab.webp&quot;,
                &quot;alt&quot;: null,
                &quot;description&quot;: null,
                &quot;original_name&quot;: &quot;card-news-history-coins-2-xxl.webp&quot;,
                &quot;extension&quot;: &quot;webp&quot;,
                &quot;size&quot;: 90200
            },
            &quot;LG&quot;: {
                &quot;url&quot;: &quot;http://localhost/storage/2025/04/18/96fad562c2c545294d5e344dc3d5046ce6ced5d4.webp&quot;,
                &quot;alt&quot;: null,
                &quot;description&quot;: null,
                &quot;original_name&quot;: &quot;card-news-history-coins-2-lg.webp&quot;,
                &quot;extension&quot;: &quot;webp&quot;,
                &quot;size&quot;: 50518
            },
            &quot;XS&quot;: {
                &quot;url&quot;: &quot;http://localhost/storage/2025/04/18/e2543c924cad76096a40e00d8ea47bb470c35419.webp&quot;,
                &quot;alt&quot;: null,
                &quot;description&quot;: null,
                &quot;original_name&quot;: &quot;card-news-history-coins-2-xs.webp&quot;,
                &quot;extension&quot;: &quot;webp&quot;,
                &quot;size&quot;: 42692
            }
        }
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-coins--uuid--modal" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-coins--uuid--modal"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-coins--uuid--modal"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-coins--uuid--modal" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-coins--uuid--modal">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-coins--uuid--modal" data-method="GET"
      data-path="api/v1/coins/{uuid}/modal"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-coins--uuid--modal', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-coins--uuid--modal"
                    onclick="tryItOut('GETapi-v1-coins--uuid--modal');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-coins--uuid--modal"
                    onclick="cancelTryOut('GETapi-v1-coins--uuid--modal');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-coins--uuid--modal"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/coins/{uuid}/modal</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>locale</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="locale"                data-endpoint="GETapi-v1-coins--uuid--modal"
               value="ru"
               data-component="header">
    <br>
<p>Example: <code>ru</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-CSRF-TOKEN</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-CSRF-TOKEN"                data-endpoint="GETapi-v1-coins--uuid--modal"
               value="qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1"
               data-component="header">
    <br>
<p>Example: <code>qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-coins--uuid--modal"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-coins--uuid--modal"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="GETapi-v1-coins--uuid--modal"
               value="9f179aeb-ecca-6a80-c509-f6ef20bc526a"
               data-component="url">
    <br>
<p>Example: <code>9f179aeb-ecca-6a80-c509-f6ef20bc526a</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-v1-exchange-rates-index">Получает список пар валют по типу</h2>

<p>
</p>

<p>Заголовки locale и X-CSRF-TOKEN необходимо передавать всегда, найти их можно в <head> страницы</p>

<span id="example-requests-GETapi-v1-exchange-rates-index">
<blockquote>Example request:</blockquote>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/exchange-rates/index"
);

const headers = {
    "locale": "ru",
    "X-CSRF-TOKEN": "qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "type": "architecto",
    "date": "2025-08-06",
    "currency": "architecto"
};

fetch(url, {
    method: "GET",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/v1/exchange-rates/index';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'locale' =&gt; 'ru',
            'X-CSRF-TOKEN' =&gt; 'qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
        'json' =&gt; [
            'type' =&gt; 'architecto',
            'date' =&gt; '2025-08-06',
            'currency' =&gt; 'architecto',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/v1/exchange-rates/index" \
    --header "locale: ru" \
    --header "X-CSRF-TOKEN: qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"type\": \"architecto\",
    \"date\": \"2025-08-06\",
    \"currency\": \"architecto\"
}"
</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-exchange-rates-index">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: [
        {
            &quot;unit&quot;: 1,
            &quot;currency_debit&quot;: &quot;AUD&quot;,
            &quot;currency_credit&quot;: &quot;RUB&quot;,
            &quot;buy_rate&quot;: 15.15,
            &quot;sell_rate&quot;: 57.46,
            &quot;rate_type&quot;: &quot;forex&quot;,
            &quot;date_from&quot;: &quot;2025-03-06 00:00:00&quot;,
            &quot;date_to&quot;: &quot;2025-03-06 23:59:59&quot;
        },
        {
            &quot;unit&quot;: 1,
            &quot;currency_debit&quot;: &quot;CAD&quot;,
            &quot;currency_credit&quot;: &quot;RUB&quot;,
            &quot;buy_rate&quot;: 16.31,
            &quot;sell_rate&quot;: 63.13,
            &quot;rate_type&quot;: &quot;forex&quot;,
            &quot;date_from&quot;: &quot;2025-03-06 00:00:00&quot;,
            &quot;date_to&quot;: &quot;2025-03-06 23:59:59&quot;
        }
    ]
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-exchange-rates-index" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-exchange-rates-index"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-exchange-rates-index"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-exchange-rates-index" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-exchange-rates-index">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-exchange-rates-index" data-method="GET"
      data-path="api/v1/exchange-rates/index"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-exchange-rates-index', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-exchange-rates-index"
                    onclick="tryItOut('GETapi-v1-exchange-rates-index');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-exchange-rates-index"
                    onclick="cancelTryOut('GETapi-v1-exchange-rates-index');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-exchange-rates-index"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/exchange-rates/index</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>locale</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="locale"                data-endpoint="GETapi-v1-exchange-rates-index"
               value="ru"
               data-component="header">
    <br>
<p>Example: <code>ru</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-CSRF-TOKEN</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-CSRF-TOKEN"                data-endpoint="GETapi-v1-exchange-rates-index"
               value="qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1"
               data-component="header">
    <br>
<p>Example: <code>qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-exchange-rates-index"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-exchange-rates-index"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="type"                data-endpoint="GETapi-v1-exchange-rates-index"
               value="cash"
               data-component="url">
    <br>
<p>Тип Example: <code>cash</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>date</code></b>&nbsp;&nbsp;
<small>date</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="date"                data-endpoint="GETapi-v1-exchange-rates-index"
               value="2025-03-06"
               data-component="url">
    <br>
<p>Дата Example: <code>2025-03-06</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>currency</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="currency"                data-endpoint="GETapi-v1-exchange-rates-index"
               value="USD"
               data-component="url">
    <br>
<p>Валюта Example: <code>USD</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="type"                data-endpoint="GETapi-v1-exchange-rates-index"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>date</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="date"                data-endpoint="GETapi-v1-exchange-rates-index"
               value="2025-08-06"
               data-component="body">
    <br>
<p>Must be a valid date in the format <code>Y-m-d</code>. Example: <code>2025-08-06</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>currency</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="currency"                data-endpoint="GETapi-v1-exchange-rates-index"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-v1-exchange-rates-chart">Получает цены по паре валют сгрппированые по дням</h2>

<p>
</p>

<p>Заголовки locale и X-CSRF-TOKEN необходимо передавать всегда, найти их можно в <head> страницы</p>

<span id="example-requests-GETapi-v1-exchange-rates-chart">
<blockquote>Example request:</blockquote>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/exchange-rates/chart"
);

const headers = {
    "locale": "ru",
    "X-CSRF-TOKEN": "qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "type": "architecto",
    "currency_debit": "architecto",
    "currency_credit": "architecto",
    "date_from": "2025-08-06",
    "date_to": "2025-08-06"
};

fetch(url, {
    method: "GET",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/v1/exchange-rates/chart';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'locale' =&gt; 'ru',
            'X-CSRF-TOKEN' =&gt; 'qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
        'json' =&gt; [
            'type' =&gt; 'architecto',
            'currency_debit' =&gt; 'architecto',
            'currency_credit' =&gt; 'architecto',
            'date_from' =&gt; '2025-08-06',
            'date_to' =&gt; '2025-08-06',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/v1/exchange-rates/chart" \
    --header "locale: ru" \
    --header "X-CSRF-TOKEN: qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"type\": \"architecto\",
    \"currency_debit\": \"architecto\",
    \"currency_credit\": \"architecto\",
    \"date_from\": \"2025-08-06\",
    \"date_to\": \"2025-08-06\"
}"
</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-exchange-rates-chart">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: [
        {
            &quot;currency_debit&quot;: &quot;USD&quot;,
            &quot;currency_credit&quot;: &quot;RUB&quot;,
            &quot;buy_rate&quot;: 15.15,
            &quot;sell_rate&quot;: 57.46,
            &quot;date&quot;: &quot;2025-03-07&quot;
        },
        {
            &quot;currency_debit&quot;: &quot;USD&quot;,
            &quot;currency_credit&quot;: &quot;RUB&quot;,
            &quot;buy_rate&quot;: 16.31,
            &quot;sell_rate&quot;: 63.13,
            &quot;date_from&quot;: &quot;2025-03-06&quot;
        }
    ]
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-exchange-rates-chart" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-exchange-rates-chart"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-exchange-rates-chart"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-exchange-rates-chart" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-exchange-rates-chart">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-exchange-rates-chart" data-method="GET"
      data-path="api/v1/exchange-rates/chart"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-exchange-rates-chart', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-exchange-rates-chart"
                    onclick="tryItOut('GETapi-v1-exchange-rates-chart');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-exchange-rates-chart"
                    onclick="cancelTryOut('GETapi-v1-exchange-rates-chart');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-exchange-rates-chart"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/exchange-rates/chart</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>locale</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="locale"                data-endpoint="GETapi-v1-exchange-rates-chart"
               value="ru"
               data-component="header">
    <br>
<p>Example: <code>ru</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-CSRF-TOKEN</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-CSRF-TOKEN"                data-endpoint="GETapi-v1-exchange-rates-chart"
               value="qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1"
               data-component="header">
    <br>
<p>Example: <code>qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-exchange-rates-chart"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-exchange-rates-chart"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="type"                data-endpoint="GETapi-v1-exchange-rates-chart"
               value="cash"
               data-component="url">
    <br>
<p>Тип Example: <code>cash</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>currency_debit</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="currency_debit"                data-endpoint="GETapi-v1-exchange-rates-chart"
               value="USD"
               data-component="url">
    <br>
<p>Валюта 1 Example: <code>USD</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>currency_credit</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="currency_credit"                data-endpoint="GETapi-v1-exchange-rates-chart"
               value="RUB"
               data-component="url">
    <br>
<p>Валюта 2 Example: <code>RUB</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>date_from</code></b>&nbsp;&nbsp;
<small>date</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="date_from"                data-endpoint="GETapi-v1-exchange-rates-chart"
               value="2025-03-08"
               data-component="url">
    <br>
<p>Дата конечная (если не задана, те берется текущая) Example: <code>2025-03-08</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="type"                data-endpoint="GETapi-v1-exchange-rates-chart"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>currency_debit</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="currency_debit"                data-endpoint="GETapi-v1-exchange-rates-chart"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>currency_credit</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="currency_credit"                data-endpoint="GETapi-v1-exchange-rates-chart"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>date_from</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="date_from"                data-endpoint="GETapi-v1-exchange-rates-chart"
               value="2025-08-06"
               data-component="body">
    <br>
<p>validation.date Must be a valid date in the format <code>Y-m-d</code>. Example: <code>2025-08-06</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>date_to</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="date_to"                data-endpoint="GETapi-v1-exchange-rates-chart"
               value="2025-08-06"
               data-component="body">
    <br>
<p>validation.date Must be a valid date in the format <code>Y-m-d</code>. Example: <code>2025-08-06</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-v1-exchange-rates-index-csv">(CSV) Скачивает список пар валют по типу</h2>

<p>
</p>

<p>Заголовки locale и X-CSRF-TOKEN необходимо передавать всегда, найти их можно в <head> страницы</p>

<span id="example-requests-GETapi-v1-exchange-rates-index-csv">
<blockquote>Example request:</blockquote>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/exchange-rates/index/csv"
);

const headers = {
    "locale": "ru",
    "X-CSRF-TOKEN": "qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "type": "architecto",
    "date": "2025-08-06",
    "currency": "architecto"
};

fetch(url, {
    method: "GET",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/v1/exchange-rates/index/csv';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'locale' =&gt; 'ru',
            'X-CSRF-TOKEN' =&gt; 'qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
        'json' =&gt; [
            'type' =&gt; 'architecto',
            'date' =&gt; '2025-08-06',
            'currency' =&gt; 'architecto',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/v1/exchange-rates/index/csv" \
    --header "locale: ru" \
    --header "X-CSRF-TOKEN: qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"type\": \"architecto\",
    \"date\": \"2025-08-06\",
    \"currency\": \"architecto\"
}"
</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-exchange-rates-index-csv">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">currency_debit;currency_credit;buy_rate;sell_rate
AUD;RUB;10.95;53.21
CAD;RUB;11.74;58.55
CHF;RUB;56.99;95.06
DKK;RUB;2.84;12.23
EUR;CAD;1.5604;2.5357
EUR;GBP;0.5804;1.1024
EUR;NOK;11.638;19.4323
EUR;RUB;84.86;98.49
EUR;USD;1.0028;1.1777
GBP;RUB;83.32;129.36
JPY;RUB;0.2;0.8
NOK;RUB;2.04;7.91
SEK;RUB;2.15;8.28
USD;CAD;1.4346;2.3035
USD;CHF;0.8784;1.5216
USD;DKK;6.9013;11.3018
USD;GBP;1.153;1.4386
USD;NOK;10.6794;17.7203
USD;RUB;78.13;90.71
</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-exchange-rates-index-csv" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-exchange-rates-index-csv"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-exchange-rates-index-csv"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-exchange-rates-index-csv" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-exchange-rates-index-csv">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-exchange-rates-index-csv" data-method="GET"
      data-path="api/v1/exchange-rates/index/csv"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-exchange-rates-index-csv', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-exchange-rates-index-csv"
                    onclick="tryItOut('GETapi-v1-exchange-rates-index-csv');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-exchange-rates-index-csv"
                    onclick="cancelTryOut('GETapi-v1-exchange-rates-index-csv');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-exchange-rates-index-csv"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/exchange-rates/index/csv</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>locale</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="locale"                data-endpoint="GETapi-v1-exchange-rates-index-csv"
               value="ru"
               data-component="header">
    <br>
<p>Example: <code>ru</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-CSRF-TOKEN</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-CSRF-TOKEN"                data-endpoint="GETapi-v1-exchange-rates-index-csv"
               value="qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1"
               data-component="header">
    <br>
<p>Example: <code>qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-exchange-rates-index-csv"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-exchange-rates-index-csv"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="type"                data-endpoint="GETapi-v1-exchange-rates-index-csv"
               value="cash"
               data-component="url">
    <br>
<p>Тип Example: <code>cash</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>date</code></b>&nbsp;&nbsp;
<small>date</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="date"                data-endpoint="GETapi-v1-exchange-rates-index-csv"
               value="2025-03-06"
               data-component="url">
    <br>
<p>Дата Example: <code>2025-03-06</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>currency</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="currency"                data-endpoint="GETapi-v1-exchange-rates-index-csv"
               value="USD"
               data-component="url">
    <br>
<p>Валюта Example: <code>USD</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="type"                data-endpoint="GETapi-v1-exchange-rates-index-csv"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>date</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="date"                data-endpoint="GETapi-v1-exchange-rates-index-csv"
               value="2025-08-06"
               data-component="body">
    <br>
<p>Must be a valid date in the format <code>Y-m-d</code>. Example: <code>2025-08-06</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>currency</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="currency"                data-endpoint="GETapi-v1-exchange-rates-index-csv"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-v1-exchange-rates-index-xlsx">(XLSX) Скачивает список пар валют по типу, формат</h2>

<p>
</p>

<p>Заголовки locale и X-CSRF-TOKEN необходимо передавать всегда, найти их можно в <head> страницы</p>

<span id="example-requests-GETapi-v1-exchange-rates-index-xlsx">
<blockquote>Example request:</blockquote>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/exchange-rates/index/xlsx"
);

const headers = {
    "locale": "ru",
    "X-CSRF-TOKEN": "qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "type": "architecto",
    "date": "2025-08-06",
    "currency": "architecto"
};

fetch(url, {
    method: "GET",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/v1/exchange-rates/index/xlsx';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'locale' =&gt; 'ru',
            'X-CSRF-TOKEN' =&gt; 'qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
        'json' =&gt; [
            'type' =&gt; 'architecto',
            'date' =&gt; '2025-08-06',
            'currency' =&gt; 'architecto',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/v1/exchange-rates/index/xlsx" \
    --header "locale: ru" \
    --header "X-CSRF-TOKEN: qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"type\": \"architecto\",
    \"date\": \"2025-08-06\",
    \"currency\": \"architecto\"
}"
</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-exchange-rates-index-xlsx">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">PK   JsZG�D�Z  �    [Content_Types].xmlSV  ���N�0E�|E�-J��@5��*Q&gt;`�&#039;�UǶl���L����@�nbE�gr=��tW�d�&gt;(k
6�r��V*�,���)�cI�`$hk�`{l:�/�CBb
V���9��Bf�RZ_C�W���
��o�k&quot;���ƃM�/�Jb2��&amp;�i���(#?�&lt;t]0pN+�
�#QS[�J��b]�$km�~�^c�
�#�P!�Zg��&lt;��:&amp;�;r�2���y�C�)�=�R���C�u��A�~�aK����ջ��K�ެY��:��޺�	5� l��(SG��:�^��&chi;��Q��xH��&amp;�v&gt;X?c��k�*�(_����}�&gt;��k�PK   JsZ�78�   K    _rels/.relsSV  ���j�0��{
�{���1F�^ʠ�2��l�$���-}�y����&Icirc;��O��v�y�;�؋Ӱ.JP��޵^�����Yű�3G�Ww�g)��&gt;�qQC��D���b!�]�i$L��3����2n���oT�:Z�h����[��4�ი��]��yN�,ە�&gt;�&gt;�j
-&#039;V�)�#��EF^6��n�8q&quot;K��H��&gt;_ׄ���eƏ�&lt;⇄�Ud�v��T�PK   JsZ�$�V�   �    xl/_rels/workbook.xml.relsSV  ���j�0D�
��ZvZJ)�s)�\[����LlIh7m��UH��Ĭؙ�H��8�OL���*J�M���|4�g��[=�
&amp;$��w�74�r}$�M&lt;)p��EJ2GME���MҨ9��ɨ�^w(We�$���O��
��V �)��C�_�9��J�$���/�:dG]d���WK�s��s��&lt;�[�V�tB��)?����0_!��!��4�E�ǩy���PK   JsZad���  E    docProps/app.xmlSV  �SAn�0���1e�(
�b�:-rhPv��ZYD(��n��/%&Ecirc;��T�fg��T���=&amp;��Wb�(E�ބ�C%��o&gt;��|.x��	I��j�B�����*�2ǵ�dZ���s�	��e:��4��]0/z����$���k�o�d(Ύ�״f�GO�S�~Z}��Y���I�B�ŷ�A�伩���K�|ҥ��R�8�dc݀#T�P��̶`i��G�!d�䩭D��8��!Y�,&beta;s1b����3��LJN���9��rdp-�S���#�-;�����x9O&lt;f�e|��?���E�y�rB�ဃvB?��Ǹw�x�5�v-$��L�0�&gt;�M.���&Eacute;�멤M�����mcx1O�_���E��P.���@�PK   JsZw���r      docProps/core.xmlSV  ��QO�0��K_�h��2F&quot;�&#039;IL��km/P�ڦ�:���:������ӯ������*���S��I@#��L��j�ސ�#גWF&Ocirc;��ɬ�(�ͅq���
|@���N���z����QH�`���9�6�r���cƮi�%GN;`j&quot;9 ����U �
j��i6��)��j���|K�
[F���{5��5��g�u��WM��@�B�\8�h\��w�4:����߼�Ǌ{\���
�]�;�;R��1 �0^�/st^&amp;�Ղ�c6�J�$�nW�6Ϯ��꒱��n�3ȉZn��H�]��
�j�+�&#039;�~������p�bx�e��~�?��A`o&quot;t���1N�26vR�K�m�k{�:{��PK   JsZs�{Y�  �    xl/theme/theme1.xmlSV  �YOo�6��S���l)u�:E��햦�C��DK�)Q 餾�q��aݰˀ�v�h�]�O�����
{�c���4i3lC�-������Q�z�A��!��c9�&quot;������pp�m!�p`�ұfDZ�6?��7TDb��&lt;��cEJ��-}���2OIkc.b�`(B;����n6kv�ib����xL}��Kks&mu;��+Q2��8�s�:E�&amp;N�#g��:Ĭc����e!�������?��y�^1UC���OIW�fN&#039;�т���W����U\�����},uV���t�&lt;5P�ʻ��n��o��׻ݮ�^���xw�n��[�
�]�U��[��Z�-�k+����5���A��d��s�d��#��|,Q���
�D����b �&lt;�X��YJ��\�#Aq&amp; o��S�\��d!�����Q�!#��W�x��)z�����g�&gt;~���O�8	u�}��7��?�~���f���鯿|a*��&#039;�?{��������%�H�iL$�E��&gt;��6� 2�F�V(pH���
��3�K�&lambda;+� ��ק�+�Db�����.�˅ќ�L�n�4	���T��c|h��;�4��LM,{���� �8$	Q([�Bd�(��u���K&gt;V�E]L�.ґ2ݠ1�efRB]���]����~�V����XVq�u&lt;U86j�c�#ob��&lt;�	��p� �!a�&quot;��涘U��P��a�e����NLț�s��&#039;�ǩQg�D:�C9�-��WF%x5C�1�&#039;��K�:_Zߡad� ��T�R��j&gt;������J�䴲�(��e{߂C̔&lt;&#039;�u�X���4�#��+�
�.V�\����,Ŷ�k�l���{L;P3Fnʼ�K0/�d&gt;ȉ}~�c)��&Omicron;���c���� ��%��dJ�r	���w~E�`s&gt;���j��tK�o.��P�Z��
k]y;aN&lt;�4�3K�N�fkބ�A8{��5ѰQ0#A��&lt;,&quot;န1r��8�3���z�i��[o&#039;�,A�Ź5��Rc%J�j:��:BG����,��c����8~2+U��I��Ui�k�����m�4j��H�T�XFU�4�,�ozn懋1�P�&Phi;E��Z�&#039;CK�c⫚��\�SE�A���}z���
����9�P��x��/���k�2;0K#\֤���?/t�G�zv��ohJ�M��]S��n+ȯ^���=ڱ�P�*�F�hrY����TB,{���J�u��Q�0R�4D�B�S� dO�v�������9���,ԕi�;&quot;����]��P4�&amp;�#r�ɠ٦����p���t&gt;��KA�yzW+��Q��v*��m�-nzg&gt;jS����
7&gt;[��C��G���F��.�o19�ۚq���Z��]�l&gt;5g�j�}��7w�g�w�������L&gt;Z�3����m�M���{�p)��� &gt;��t�oPK   JsZ)�{�  x    xl/sharedStrings.xmlSV  }��n�@��}
�w�cc	`�MMZ���Yaإ;CS޾�YL���͟��˟�r��`�UȦ�P��KuY�s�A�*��V��-�� ��&gt;�0dQ�s�Y�ĉn@��M-�o͕cc@�X P]qO�G^�R1�U�W�n�̛�(�2
(�Zc�3�4�sI�(�lf �sۥF�����5#��bt}W���*��蘬G�K,l�	o;]8B���gě���x5���l���m�M�6z^l�&gt;
&amp;����&ccedil;�N�?A޿N�PK   JsZ=�%�  �    xl/styles.xmlSV  �SM��0��W߻NZ�%��=t)�zub%c�/le���׎3���\��$=ɲR=]�&quot;g�AZS��Lo�4cM��(	ȍ�����&gt;5婢��� �����y��@iBMO�П@��`������Gb!)i�E�i.m*3�Vc ��ִ���k6���h����ZC����)c��f�,��[e=�cWӶ-�/ц�U�W��2�,^�ېJ�:�L4���M����`k��D������.a9b��zo?�L5��c���)�hKND�#���p�$�+��=(��^��p�}H~��&quot;���_alh�Y&amp;I���_�^�ג����&#039;�95�6oH��&#039;݁o�%��D���hl�%G��hlms7���o,I�Q��TM���$J������{����S�&quot;`��㍪�����L�Q?�����-t�i����?PK   JsZ\��.�  �    xl/workbook.xmlSV  ��KOA�����]*@m�R�i��@%��ɬ���������L��rb/���;?�Nm ����V+6��:�k�|�^+bz�b�N?��ś�6�u��J�g��_�@�7��1P�G�4k�#xCG1A��7,j�kHrLO# {׼k۳��
���q��e�����&quot;�aY�FL����T&amp;���˼N+g�?���w�DԸ��yJ&#039;tE9mOu����uV�	v�V#�｣y����EU�2n`e֝�f�Dǐ/���T�s�&rsquo;�����z|*sƑ��_bƧظ��s��⫹ҋ���}�f�� ��Y+�6H�F����vP�j��Uov�*T
�@�K+W2�0��&lt;�UR�2{0@_ ��e&amp;[��(yꧫ�M8w�����&#039;�DR~�����5�������ro/��p��PK   JsZ�d��0  �    xl/worksheets/sheet1.xmlSV  ���r�8��)(�G�9�r&lt;�&gt;$3U���$�{M�lS�
�N��W��`����5�I-�W/���q��JYqg�L�	ۥ�����Kh���]���ޙ�2�.�X\���
C�We�H�䴢�L�z���̣�|6��#�㊰�R�3��B&gt;�&igrave;�s�])�f�e��&lt;Na&Chi;�`�}��KN9-D��,��:�eu����o�����Iq�*�x���i�Y��$,W�)�Y��|ϧ��	Y�&lt;���T~��J�6�i���&amp;�i����`&lt;~��&gt;J�8�@����1e���ɗvYZПܨN�L�cE3v��g^���Q���bv��K���Ejp��3����m���?)�T�߆�_�iFAwM�\_{���rH�yud���~�td�
~�����Y�M��cQ&piv;��X��c��L�4��$�T&gt;�����&amp;v�l�$��}|ʄ|�7�`]⚆Z��L��zQ���̪�Bob/�]ޮ_�g��8��e�J&gt;���bv�i%J[u5�k�f��MWs�ڶ��}�y}��7m&amp;�n��(�ݙh�]-� ��&quot;��ʦU&lt;��ڢl��&quot;�����=��Q&lt;�;Sۈ���9�e$жa�*^H&lt;�|� |��L�sG���L��V.��&gt;��L7�y��5&gt;�s1&gt;w�7��ugj;��&gt;�=z$Է�S�@l��y���y�Q&lt;�;S+������o���[:���=��N��G}џ��&quot;bO��m��.��b��5i ��L@GC�&#039;j������h�QRD\gP�!�b���h�1�#� F�KBm7������a|�&gt;�ƿ�F�WuF���hY���7�@?���:h��:i_��oL �n�S��;��P7UD��ы9 ������H���`^�Pg�����w8� �
0���R�W�$�=`&amp;P�Sl���Z{��1�����F)!��0��ׁ)f��x�-�꫺! el���oZ��!�rt�
�������|��::�=������Ͷ� �`��q��S]�u:Ҧ[�2l�&amp;݃c�a��� @�LqB0n� DY{�� �~)�jx+n�FlsC��!��`�A��Fȭ��H�C� T��֠?�Y#@�L1G��9�1��ꩃFA���
XI�E�A� sF6�l��:�����x,�.�q��d�㬢���3��5����+�T���^*2}��m��-X����+��קc����pϘ�&gt;���E��(����m�R���M+��T�/�GI\�����T��[#L=���ıy�?��;v)^��x&lt;S޴�nM��PK   JsZ�KR&quot;x   �   #  xl/worksheets/_rels/sheet1.xml.relsSV  M�1! {_A��@c�q� ��p+a!,1�{)-&#039;��y����$�p�(bW�����~ݟAIG�0&amp;_X��|��}4b5&amp;,B���@e*�x�gi���uE�BO�h�I����PK   JsZG�D�Z  �                   [Content_Types].xmlPK   JsZ�78�   K               �  _rels/.relsPK   JsZ�$�V�   �               �  xl/_rels/workbook.xml.relsPK   JsZad���  E               �  docProps/app.xmlPK   JsZw���r                 �  docProps/core.xmlPK   JsZs�{Y�  �               &#039;  xl/theme/theme1.xmlPK   JsZ)�{�  x                 xl/sharedStrings.xmlPK   JsZ=�%�  �               ]  xl/styles.xmlPK   JsZ\��.�  �               O  xl/workbook.xmlPK   JsZ�d��0  �               ,  xl/worksheets/sheet1.xmlPK   JsZ�KR&quot;x   �   #             �  xl/worksheets/_rels/sheet1.xml.relsPK      �  S    </code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-exchange-rates-index-xlsx" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-exchange-rates-index-xlsx"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-exchange-rates-index-xlsx"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-exchange-rates-index-xlsx" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-exchange-rates-index-xlsx">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-exchange-rates-index-xlsx" data-method="GET"
      data-path="api/v1/exchange-rates/index/xlsx"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-exchange-rates-index-xlsx', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-exchange-rates-index-xlsx"
                    onclick="tryItOut('GETapi-v1-exchange-rates-index-xlsx');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-exchange-rates-index-xlsx"
                    onclick="cancelTryOut('GETapi-v1-exchange-rates-index-xlsx');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-exchange-rates-index-xlsx"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/exchange-rates/index/xlsx</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>locale</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="locale"                data-endpoint="GETapi-v1-exchange-rates-index-xlsx"
               value="ru"
               data-component="header">
    <br>
<p>Example: <code>ru</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-CSRF-TOKEN</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-CSRF-TOKEN"                data-endpoint="GETapi-v1-exchange-rates-index-xlsx"
               value="qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1"
               data-component="header">
    <br>
<p>Example: <code>qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-exchange-rates-index-xlsx"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-exchange-rates-index-xlsx"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="type"                data-endpoint="GETapi-v1-exchange-rates-index-xlsx"
               value="cash"
               data-component="url">
    <br>
<p>Тип Example: <code>cash</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>date</code></b>&nbsp;&nbsp;
<small>date</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="date"                data-endpoint="GETapi-v1-exchange-rates-index-xlsx"
               value="2025-03-06"
               data-component="url">
    <br>
<p>Дата Example: <code>2025-03-06</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>currency</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="currency"                data-endpoint="GETapi-v1-exchange-rates-index-xlsx"
               value="USD"
               data-component="url">
    <br>
<p>Валюта Example: <code>USD</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="type"                data-endpoint="GETapi-v1-exchange-rates-index-xlsx"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>date</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="date"                data-endpoint="GETapi-v1-exchange-rates-index-xlsx"
               value="2025-08-06"
               data-component="body">
    <br>
<p>Must be a valid date in the format <code>Y-m-d</code>. Example: <code>2025-08-06</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>currency</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="currency"                data-endpoint="GETapi-v1-exchange-rates-index-xlsx"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-v1-exchange-rates-chart-csv">(CSV) Скачивает цены по паре валют сгруппированые по дням</h2>

<p>
</p>

<p>Заголовки locale и X-CSRF-TOKEN необходимо передавать всегда, найти их можно в <head> страницы</p>

<span id="example-requests-GETapi-v1-exchange-rates-chart-csv">
<blockquote>Example request:</blockquote>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/exchange-rates/chart/csv"
);

const headers = {
    "locale": "ru",
    "X-CSRF-TOKEN": "qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "type": "architecto",
    "currency_debit": "architecto",
    "currency_credit": "architecto",
    "date_from": "2025-08-06",
    "date_to": "2025-08-06"
};

fetch(url, {
    method: "GET",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/v1/exchange-rates/chart/csv';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'locale' =&gt; 'ru',
            'X-CSRF-TOKEN' =&gt; 'qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
        'json' =&gt; [
            'type' =&gt; 'architecto',
            'currency_debit' =&gt; 'architecto',
            'currency_credit' =&gt; 'architecto',
            'date_from' =&gt; '2025-08-06',
            'date_to' =&gt; '2025-08-06',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/v1/exchange-rates/chart/csv" \
    --header "locale: ru" \
    --header "X-CSRF-TOKEN: qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"type\": \"architecto\",
    \"currency_debit\": \"architecto\",
    \"currency_credit\": \"architecto\",
    \"date_from\": \"2025-08-06\",
    \"date_to\": \"2025-08-06\"
}"
</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-exchange-rates-chart-csv">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">currency_debit;currency_credit;buy_rate;sell_rate;date
USD;RUB;78.13;90.71;2025-03-18
USD;RUB;79.28;91.86;2025-03-17
</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-exchange-rates-chart-csv" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-exchange-rates-chart-csv"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-exchange-rates-chart-csv"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-exchange-rates-chart-csv" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-exchange-rates-chart-csv">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-exchange-rates-chart-csv" data-method="GET"
      data-path="api/v1/exchange-rates/chart/csv"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-exchange-rates-chart-csv', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-exchange-rates-chart-csv"
                    onclick="tryItOut('GETapi-v1-exchange-rates-chart-csv');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-exchange-rates-chart-csv"
                    onclick="cancelTryOut('GETapi-v1-exchange-rates-chart-csv');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-exchange-rates-chart-csv"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/exchange-rates/chart/csv</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>locale</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="locale"                data-endpoint="GETapi-v1-exchange-rates-chart-csv"
               value="ru"
               data-component="header">
    <br>
<p>Example: <code>ru</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-CSRF-TOKEN</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-CSRF-TOKEN"                data-endpoint="GETapi-v1-exchange-rates-chart-csv"
               value="qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1"
               data-component="header">
    <br>
<p>Example: <code>qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-exchange-rates-chart-csv"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-exchange-rates-chart-csv"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="type"                data-endpoint="GETapi-v1-exchange-rates-chart-csv"
               value="cash"
               data-component="url">
    <br>
<p>Тип Example: <code>cash</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>currency_debit</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="currency_debit"                data-endpoint="GETapi-v1-exchange-rates-chart-csv"
               value="USD"
               data-component="url">
    <br>
<p>Валюта 1 Example: <code>USD</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>currency_credit</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="currency_credit"                data-endpoint="GETapi-v1-exchange-rates-chart-csv"
               value="RUB"
               data-component="url">
    <br>
<p>Валюта 2 Example: <code>RUB</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>date_from</code></b>&nbsp;&nbsp;
<small>date</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="date_from"                data-endpoint="GETapi-v1-exchange-rates-chart-csv"
               value="2025-03-08"
               data-component="url">
    <br>
<p>Дата конечная (если не задана, те берется текущая) Example: <code>2025-03-08</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="type"                data-endpoint="GETapi-v1-exchange-rates-chart-csv"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>currency_debit</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="currency_debit"                data-endpoint="GETapi-v1-exchange-rates-chart-csv"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>currency_credit</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="currency_credit"                data-endpoint="GETapi-v1-exchange-rates-chart-csv"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>date_from</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="date_from"                data-endpoint="GETapi-v1-exchange-rates-chart-csv"
               value="2025-08-06"
               data-component="body">
    <br>
<p>validation.date Must be a valid date in the format <code>Y-m-d</code>. Example: <code>2025-08-06</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>date_to</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="date_to"                data-endpoint="GETapi-v1-exchange-rates-chart-csv"
               value="2025-08-06"
               data-component="body">
    <br>
<p>validation.date Must be a valid date in the format <code>Y-m-d</code>. Example: <code>2025-08-06</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-v1-exchange-rates-chart-xlsx">(XLSX) Скачивает цены по паре валют сгруппированые по дням</h2>

<p>
</p>

<p>Заголовки locale и X-CSRF-TOKEN необходимо передавать всегда, найти их можно в <head> страницы</p>

<span id="example-requests-GETapi-v1-exchange-rates-chart-xlsx">
<blockquote>Example request:</blockquote>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/exchange-rates/chart/xlsx"
);

const headers = {
    "locale": "ru",
    "X-CSRF-TOKEN": "qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "type": "architecto",
    "currency_debit": "architecto",
    "currency_credit": "architecto",
    "date_from": "2025-08-06",
    "date_to": "2025-08-06"
};

fetch(url, {
    method: "GET",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/v1/exchange-rates/chart/xlsx';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'locale' =&gt; 'ru',
            'X-CSRF-TOKEN' =&gt; 'qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
        'json' =&gt; [
            'type' =&gt; 'architecto',
            'currency_debit' =&gt; 'architecto',
            'currency_credit' =&gt; 'architecto',
            'date_from' =&gt; '2025-08-06',
            'date_to' =&gt; '2025-08-06',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/v1/exchange-rates/chart/xlsx" \
    --header "locale: ru" \
    --header "X-CSRF-TOKEN: qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"type\": \"architecto\",
    \"currency_debit\": \"architecto\",
    \"currency_credit\": \"architecto\",
    \"date_from\": \"2025-08-06\",
    \"date_to\": \"2025-08-06\"
}"
</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-exchange-rates-chart-xlsx">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">PK   �DsZG�D�Z  �    [Content_Types].xmlSV  ���N�0E�|E�-J��@5��*Q&gt;`�&#039;�UǶl���L����@�nbE�gr=��tW�d�&gt;(k
6�r��V*�,���)�cI�`$hk�`{l:�/�CBb
V���9��Bf�RZ_C�W���
��o�k&quot;���ƃM�/�Jb2��&amp;�i���(#?�&lt;t]0pN+�
�#QS[�J��b]�$km�~�^c�
�#�P!�Zg��&lt;��:&amp;�;r�2���y�C�)�=�R���C�u��A�~�aK����ջ��K�ެY��:��޺�	5� l��(SG��:�^��&chi;��Q��xH��&amp;�v&gt;X?c��k�*�(_����}�&gt;��k�PK   �DsZ�78�   K    _rels/.relsSV  ���j�0��{
�{���1F�^ʠ�2��l�$���-}�y����&Icirc;��O��v�y�;�؋Ӱ.JP��޵^�����Yű�3G�Ww�g)��&gt;�qQC��D���b!�]�i$L��3����2n���oT�:Z�h����[��4�ი��]��yN�,ە�&gt;�&gt;�j
-&#039;V�)�#��EF^6��n�8q&quot;K��H��&gt;_ׄ���eƏ�&lt;⇄�Ud�v��T�PK   �DsZ�$�V�   �    xl/_rels/workbook.xml.relsSV  ���j�0D�
��ZvZJ)�s)�\[����LlIh7m��UH��Ĭؙ�H��8�OL���*J�M���|4�g��[=�
&amp;$��w�74�r}$�M&lt;)p��EJ2GME���MҨ9��ɨ�^w(We�$���O��
��V �)��C�_�9��J�$���/�:dG]d���WK�s��s��&lt;�[�V�tB��)?����0_!��!��4�E�ǩy���PK   �DsZad���  E    docProps/app.xmlSV  �SAn�0���1e�(
�b�:-rhPv��ZYD(��n��/%&Ecirc;��T�fg��T���=&amp;��Wb�(E�ބ�C%��o&gt;��|.x��	I��j�B�����*�2ǵ�dZ���s�	��e:��4��]0/z����$���k�o�d(Ύ�״f�GO�S�~Z}��Y���I�B�ŷ�A�伩���K�|ҥ��R�8�dc݀#T�P��̶`i��G�!d�䩭D��8��!Y�,&beta;s1b����3��LJN���9��rdp-�S���#�-;�����x9O&lt;f�e|��?���E�y�rB�ဃvB?��Ǹw�x�5�v-$��L�0�&gt;�M.���&Eacute;�멤M�����mcx1O�_���E��P.���@�PK   �DsZ竓fr      docProps/core.xmlSV  ���N�0D�|E�+J�4�( NTB�\�����m�i��iS
�8E�?�\^�:���s�MI@#�^��jy��H�k�k�aN:��:+�-�q���
|@������z����IH�`��pҭ��b��@��]��K����ԎD�GJ1&quot;퇫#@

54���l��c�5����lv���1��j�m;i��g�e��WM��@�R�B8�h\��[mZ����߼�ǚ{\���ț�w�w�ܯ9`@&amp;a�bX��&lt;�w�{RM��&quot;ey�]-٬�/�,?g�`��r�6����=Pb����Z���Ɇ;�� `�c���/���c��A���w8��m�k�����U�R�~k���N^q�PK   �DsZs�{Y�  �    xl/theme/theme1.xmlSV  �YOo�6��S���l)u�:E��햦�C��DK�)Q 餾�q��aݰˀ�v�h�]�O�����
{�c���4i3lC�-������Q�z�A��!��c9�&quot;������pp�m!�p`�ұfDZ�6?��7TDb��&lt;��cEJ��-}���2OIkc.b�`(B;����n6kv�ib����xL}��Kks&mu;��+Q2��8�s�:E�&amp;N�#g��:Ĭc����e!�������?��y�^1UC���OIW�fN&#039;�т���W����U\�����},uV���t�&lt;5P�ʻ��n��o��׻ݮ�^���xw�n��[�
�]�U��[��Z�-�k+����5���A��d��s�d��#��|,Q���
�D����b �&lt;�X��YJ��\�#Aq&amp; o��S�\��d!�����Q�!#��W�x��)z�����g�&gt;~���O�8	u�}��7��?�~���f���鯿|a*��&#039;�?{��������%�H�iL$�E��&gt;��6� 2�F�V(pH���
��3�K�&lambda;+� ��ק�+�Db�����.�˅ќ�L�n�4	���T��c|h��;�4��LM,{���� �8$	Q([�Bd�(��u���K&gt;V�E]L�.ґ2ݠ1�efRB]���]����~�V����XVq�u&lt;U86j�c�#ob��&lt;�	��p� �!a�&quot;��涘U��P��a�e����NLț�s��&#039;�ǩQg�D:�C9�-��WF%x5C�1�&#039;��K�:_Zߡad� ��T�R��j&gt;������J�䴲�(��e{߂C̔&lt;&#039;�u�X���4�#��+�
�.V�\����,Ŷ�k�l���{L;P3Fnʼ�K0/�d&gt;ȉ}~�c)��&Omicron;���c���� ��%��dJ�r	���w~E�`s&gt;���j��tK�o.��P�Z��
k]y;aN&lt;�4�3K�N�fkބ�A8{��5ѰQ0#A��&lt;,&quot;န1r��8�3���z�i��[o&#039;�,A�Ź5��Rc%J�j:��:BG����,��c����8~2+U��I��Ui�k�����m�4j��H�T�XFU�4�,�ozn懋1�P�&Phi;E��Z�&#039;CK�c⫚��\�SE�A���}z���
����9�P��x��/���k�2;0K#\֤���?/t�G�zv��ohJ�M��]S��n+ȯ^���=ڱ�P�*�F�hrY����TB,{���J�u��Q�0R�4D�B�S� dO�v�������9���,ԕi�;&quot;����]��P4�&amp;�#r�ɠ٦����p���t&gt;��KA�yzW+��Q��v*��m�-nzg&gt;jS����
7&gt;[��C��G���F��.�o19�ۚq���Z��]�l&gt;5g�j�}��7w�g�w�������L&gt;Z�3����m�M���{�p)��� &gt;��t�oPK   �DsZ�!��   q    xl/sharedStrings.xmlSV  u��J1��Or�&amp;]QkIRP��=�t3v�X3q��x�z����a��+�	}N�o7�3Hcv&gt;�5ޞ�gH69r�@~0W
�X[M��D4�q�hq�gHM�s���X����@1�^�[�O���?*&lt;�H�{nz�Ȍ��v�rtp�%~d�c��Ou9K��!\w��O��2&lt;�S/��N^w�ݿr�+���|PK   �DsZ=�%�  �    xl/styles.xmlSV  �SM��0��W߻NZ�%��=t)�zub%c�/le���׎3���\��$=ɲR=]�&quot;g�AZS��Lo�4cM��(	ȍ�����&gt;5婢��� �����y��@iBMO�П@��`������Gb!)i�E�i.m*3�Vc ��ִ���k6���h����ZC����)c��f�,��[e=�cWӶ-�/ц�U�W��2�,^�ېJ�:�L4���M����`k��D������.a9b��zo?�L5��c���)�hKND�#���p�$�+��=(��^��p�}H~��&quot;���_alh�Y&amp;I���_�^�ג����&#039;�95�6oH��&#039;݁o�%��D���hl�%G��hlms7���o,I�Q��TM���$J������{����S�&quot;`��㍪�����L�Q?�����-t�i����?PK   �DsZ\��.�  �    xl/workbook.xmlSV  ��KOA�����]*@m�R�i��@%��ɬ���������L��rb/���;?�Nm ����V+6��:�k�|�^+bz�b�N?��ś�6�u��J�g��_�@�7��1P�G�4k�#xCG1A��7,j�kHrLO# {׼k۳��
���q��e�����&quot;�aY�FL����T&amp;���˼N+g�?���w�DԸ��yJ&#039;tE9mOu����uV�	v�V#�｣y����EU�2n`e֝�f�Dǐ/���T�s�&rsquo;�����z|*sƑ��_bƧظ��s��⫹ҋ���}�f�� ��Y+�6H�F����vP�j��Uov�*T
�@�K+W2�0��&lt;�UR�2{0@_ ��e&amp;[��(yꧫ�M8w�����&#039;�DR~�����5�������ro/��p��PK   �DsZ��@��  �    xl/worksheets/sheet1.xmlSV  �UQS�0~�_�ɻ-T` �&lt;��FG���niƴ�%��ۤ���8&lt;�ݏ��}�M:���&quot;؂6\3�=@�d���z�=��XZ$T�f�����R���H01�2�z�%3#��jE�e�SJ&quot;��9��ud��&amp;�)Q�׻�rʋ�a�O�i�,$��P؊D��=��+�g�%&#039;�%�����%qQ!_&lt;�ės������ki�]����]~�iS�N�S��QgH��7+.�}�\$���~]HMW�}Q�2I?ӟn��S�{���X�xҁ��(��,q��&gt;��יu�h&gt;�����ٺ!4�3�=�,���9���,]�� f!��nZWR�9�S8�&amp;��͓T��j���,o��C#x+\5{.�9ş-܀N���|�u{��{a��$�x)����A�uIP��� �]Oz�9T�r{�j�|�e�}��+O�Q1sI&#039;���yomQ���6b7m��-���[��a�E���?*��*&lt;�mc�}���qGʢBƽ�cn��&lt;.rpT����/D���a�Y!�8uj�m�QGd�:~�ya���8�T��&amp;���qE���5�)&quot;�&amp;�j��J�W�$XIke��2/\�S)�&gt;�yq��
U�_�?�)5�w�?�3RO?v�Q���=��W�܆:�����?j�o&quot;��5���Y��5��PK   �DsZ�KR&quot;x   �   #  xl/worksheets/_rels/sheet1.xml.relsSV  M�1! {_A��@c�q� ��p+a!,1�{)-&#039;��y����$�p�(bW�����~ݟAIG�0&amp;_X��|��}4b5&amp;,B���@e*�x�gi���uE�BO�h�I����PK   �DsZG�D�Z  �                   [Content_Types].xmlPK   �DsZ�78�   K               �  _rels/.relsPK   �DsZ�$�V�   �               �  xl/_rels/workbook.xml.relsPK   �DsZad���  E               �  docProps/app.xmlPK   �DsZ竓fr                 �  docProps/core.xmlPK   �DsZs�{Y�  �               &#039;  xl/theme/theme1.xmlPK   �DsZ�!��   q                 xl/sharedStrings.xmlPK   �DsZ=�%�  �                 xl/styles.xmlPK   �DsZ\��.�  �                 xl/workbook.xmlPK   �DsZ��@��  �               �  xl/worksheets/sheet1.xmlPK   �DsZ�KR&quot;x   �   #             �  xl/worksheets/_rels/sheet1.xml.relsPK      �  �    </code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-exchange-rates-chart-xlsx" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-exchange-rates-chart-xlsx"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-exchange-rates-chart-xlsx"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-exchange-rates-chart-xlsx" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-exchange-rates-chart-xlsx">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-exchange-rates-chart-xlsx" data-method="GET"
      data-path="api/v1/exchange-rates/chart/xlsx"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-exchange-rates-chart-xlsx', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-exchange-rates-chart-xlsx"
                    onclick="tryItOut('GETapi-v1-exchange-rates-chart-xlsx');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-exchange-rates-chart-xlsx"
                    onclick="cancelTryOut('GETapi-v1-exchange-rates-chart-xlsx');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-exchange-rates-chart-xlsx"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/exchange-rates/chart/xlsx</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>locale</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="locale"                data-endpoint="GETapi-v1-exchange-rates-chart-xlsx"
               value="ru"
               data-component="header">
    <br>
<p>Example: <code>ru</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-CSRF-TOKEN</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-CSRF-TOKEN"                data-endpoint="GETapi-v1-exchange-rates-chart-xlsx"
               value="qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1"
               data-component="header">
    <br>
<p>Example: <code>qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-exchange-rates-chart-xlsx"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-exchange-rates-chart-xlsx"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="type"                data-endpoint="GETapi-v1-exchange-rates-chart-xlsx"
               value="cash"
               data-component="url">
    <br>
<p>Тип Example: <code>cash</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>currency_debit</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="currency_debit"                data-endpoint="GETapi-v1-exchange-rates-chart-xlsx"
               value="USD"
               data-component="url">
    <br>
<p>Валюта 1 Example: <code>USD</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>currency_credit</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="currency_credit"                data-endpoint="GETapi-v1-exchange-rates-chart-xlsx"
               value="RUB"
               data-component="url">
    <br>
<p>Валюта 2 Example: <code>RUB</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>date_from</code></b>&nbsp;&nbsp;
<small>date</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="date_from"                data-endpoint="GETapi-v1-exchange-rates-chart-xlsx"
               value="2025-03-08"
               data-component="url">
    <br>
<p>Дата конечная (если не задана, те берется текущая) Example: <code>2025-03-08</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="type"                data-endpoint="GETapi-v1-exchange-rates-chart-xlsx"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>currency_debit</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="currency_debit"                data-endpoint="GETapi-v1-exchange-rates-chart-xlsx"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>currency_credit</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="currency_credit"                data-endpoint="GETapi-v1-exchange-rates-chart-xlsx"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>date_from</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="date_from"                data-endpoint="GETapi-v1-exchange-rates-chart-xlsx"
               value="2025-08-06"
               data-component="body">
    <br>
<p>validation.date Must be a valid date in the format <code>Y-m-d</code>. Example: <code>2025-08-06</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>date_to</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="date_to"                data-endpoint="GETapi-v1-exchange-rates-chart-xlsx"
               value="2025-08-06"
               data-component="body">
    <br>
<p>validation.date Must be a valid date in the format <code>Y-m-d</code>. Example: <code>2025-08-06</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-v1-atm-office-filter">[Atm offices] Получает фильтры для каждого из типов</h2>

<p>
</p>

<p>Получать только один раз при переключении между типами (t). Заголовки locale и X-CSRF-TOKEN необходимо передавать всегда, найти их можно в <head> страницы</p>

<span id="example-requests-GETapi-v1-atm-office-filter">
<blockquote>Example request:</blockquote>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/atm-office/filter"
);

const headers = {
    "locale": "ru",
    "X-CSRF-TOKEN": "qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1",
    "Accept": "application/json",
    "Content-Type": "application/json",
};

let body = {
    "t": []
};

fetch(url, {
    method: "GET",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/v1/atm-office/filter';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'locale' =&gt; 'ru',
            'X-CSRF-TOKEN' =&gt; 'qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1',
            'Accept' =&gt; 'application/json',
            'Content-Type' =&gt; 'application/json',
        ],
        'json' =&gt; [
            't' =&gt; [],
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/v1/atm-office/filter" \
    --header "locale: ru" \
    --header "X-CSRF-TOKEN: qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1" \
    --header "Accept: application/json" \
    --header "Content-Type: application/json" \
    --data "{
    \"t\": []
}"
</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-atm-office-filter">
            <blockquote>
            <p>Example response (200, В icon будет подставляться название иконки из спрайта):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: [
        {
            &quot;name&quot;: &quot;Услуги&quot;,
            &quot;values&quot;: [
                {
                    &quot;name&quot;: &quot;Круглосуточно&quot;,
                    &quot;value&quot;: &quot;01978ca3-9af3-7068-8f93-3af19fc936c1&quot;
                },
                {
                    &quot;name&quot;: &quot;NFC&quot;,
                    &quot;value&quot;: &quot;01978ca3-c636-7303-ae01-b1bc80a791d3&quot;
                },
                {
                    &quot;name&quot;: &quot;Депозитарий&quot;,
                    &quot;value&quot;: &quot;01978ca5-2bb9-71ee-b83f-980e9a507a8f&quot;
                }
            ]
        },
        {
            &quot;name&quot;: &quot;Партнеры&quot;,
            &quot;values&quot;: [
                {
                    &quot;name&quot;: &quot;Райффайзен&quot;,
                    &quot;value&quot;: &quot;01985681-c501-72ca-9a80-78b7065b775a&quot;,
                    &quot;icons&quot;: {
                        &quot;main&quot;: &quot;svg-challenge&quot;,
                        &quot;point&quot;: &quot;svg-cards-delivery&quot;
                    }
                },
                {
                    &quot;name&quot;: &quot;ВТБ&quot;,
                    &quot;value&quot;: &quot;01979c30-2747-70c2-a686-568186cafab2&quot;,
                    &quot;icons&quot;: {
                        &quot;main&quot;: &quot;android-button&quot;,
                        &quot;point&quot;: &quot;loans&quot;
                    }
                },
                {
                    &quot;name&quot;: &quot;МКБ&quot;,
                    &quot;value&quot;: &quot;01985682-7443-73fb-895b-1b70ea746b51&quot;,
                    &quot;icons&quot;: {
                        &quot;main&quot;: &quot;svg-app&quot;,
                        &quot;point&quot;: &quot;svg-umbrella&quot;
                    }
                }
            ]
        }
    ]
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-atm-office-filter" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-atm-office-filter"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-atm-office-filter"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-atm-office-filter" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-atm-office-filter">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-atm-office-filter" data-method="GET"
      data-path="api/v1/atm-office/filter"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-atm-office-filter', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-atm-office-filter"
                    onclick="tryItOut('GETapi-v1-atm-office-filter');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-atm-office-filter"
                    onclick="cancelTryOut('GETapi-v1-atm-office-filter');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-atm-office-filter"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/atm-office/filter</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>locale</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="locale"                data-endpoint="GETapi-v1-atm-office-filter"
               value="ru"
               data-component="header">
    <br>
<p>Example: <code>ru</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-CSRF-TOKEN</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-CSRF-TOKEN"                data-endpoint="GETapi-v1-atm-office-filter"
               value="qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1"
               data-component="header">
    <br>
<p>Example: <code>qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-atm-office-filter"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-atm-office-filter"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>t</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="t[0]"                data-endpoint="GETapi-v1-atm-office-filter"
               data-component="url">
        <input type="text" style="display: none"
               name="t[1]"                data-endpoint="GETapi-v1-atm-office-filter"
               data-component="url">
    <br>
<p>Тип. (atms - банкоматы, offices - отделения, available - доступные отделения и банкоматы) Example: <code>t[]=atms&amp;t[]=offices&amp;t[]=available</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>atms</code></li> <li><code>offices</code></li> <li><code>available</code></li></ul>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>t</code></b>&nbsp;&nbsp;
<small>object</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="t"                data-endpoint="GETapi-v1-atm-office-filter"
               value=""
               data-component="body">
    <br>

Must be one of:
<ul style="list-style-type: square;"><li><code>offices</code></li> <li><code>atms</code></li> <li><code>available</code></li></ul>
        </div>
        </form>

                    <h2 id="endpoints-POSTapi-v1-atm-office-by-filter">[Atm offices] Получает точки на карте с доп инфой</h2>

<p>
</p>

<p>Получать при переключении между типами (t), при каждом изменении фильтра (v), при каждом перемещении по карте (с). data.*.type: 1 - atms (Банкоматы), 2 - offices (Офисы)Заголовки locale и X-CSRF-TOKEN необходимо передавать всегда, найти их можно в <head> страницы</p>

<span id="example-requests-POSTapi-v1-atm-office-by-filter">
<blockquote>Example request:</blockquote>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/atm-office/by-filter"
);

const headers = {
    "locale": "ru",
    "X-CSRF-TOKEN": "qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1",
    "Accept": "application/json",
    "Content-Type": "application/json",
};

let body = {
    "t": [
        "atms",
        "offices",
        "available"
    ],
    "v": [
        "01978ca3-9af3-7068-8f93-3af19fc936c1",
        "01979c30-2747-70c2-a686-568186cafab2"
    ],
    "c": {
        "tl": [
            37.193414472491185,
            55.86561235374814
        ],
        "br": [
            38.28581116446473,
            55.670153063753176
        ]
    }
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/v1/atm-office/by-filter';
$response = $client-&gt;post(
    $url,
    [
        'headers' =&gt; [
            'locale' =&gt; 'ru',
            'X-CSRF-TOKEN' =&gt; 'qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1',
            'Accept' =&gt; 'application/json',
            'Content-Type' =&gt; 'application/json',
        ],
        'json' =&gt; [
            't' =&gt; [
                'atms',
                'offices',
                'available',
            ],
            'v' =&gt; [
                '01978ca3-9af3-7068-8f93-3af19fc936c1',
                '01979c30-2747-70c2-a686-568186cafab2',
            ],
            'c' =&gt; [
                'tl' =&gt; [
                    37.193414472491185,
                    55.86561235374814,
                ],
                'br' =&gt; [
                    38.28581116446473,
                    55.670153063753176,
                ],
            ],
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/v1/atm-office/by-filter" \
    --header "locale: ru" \
    --header "X-CSRF-TOKEN: qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1" \
    --header "Accept: application/json" \
    --header "Content-Type: application/json" \
    --data "{
    \"t\": [
        \"atms\",
        \"offices\",
        \"available\"
    ],
    \"v\": [
        \"01978ca3-9af3-7068-8f93-3af19fc936c1\",
        \"01979c30-2747-70c2-a686-568186cafab2\"
    ],
    \"c\": {
        \"tl\": [
            37.193414472491185,
            55.86561235374814
        ],
        \"br\": [
            38.28581116446473,
            55.670153063753176
        ]
    }
}"
</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-atm-office-by-filter">
            <blockquote>
            <p>Example response (200, В icon будет подставляться название иконки из спрайта):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: [
        {
            &quot;id&quot;: &quot;0197ab0e-181d-71b8-bc29-e2ad9ba9cb7f&quot;,
            &quot;name&quot;: &quot;Банкомат ВТБ (ПАО)&quot;,
            &quot;address&quot;: &quot;г. Москва, ул. Митинская, д. 36, корп. 2&quot;,
            &quot;lat&quot;: 55.847073,
            &quot;lon&quot;: 37.362154,
            &quot;type&quot;: 1,
            &quot;partner&quot;: {
                &quot;icons&quot;: {
                    &quot;main&quot;: &quot;main-icon-from-sprite&quot;,
                    &quot;point&quot;: &quot;point-icon-from-sprite&quot;
                },
                &quot;v&quot;: &quot;ВТБ&quot;
            },
            &quot;tags&quot;: {
                &quot;t&quot;: &quot;&quot;,
                &quot;v&quot;: [
                    &quot;Снятие&quot;,
                    &quot;Внесение&quot;,
                    &quot;RUB&quot;
                ]
            },
            &quot;working_text&quot;: &quot;Пн-Пт: 10:00-20:00, Сб: 10:00-17:00&quot;,
            &quot;working_time&quot;: {
                &quot;t&quot;: &quot;Откроется в 10:00&quot;,
                &quot;s&quot;: &quot;will_open&quot;
            }
        },
        {
            &quot;id&quot;: &quot;0197ab19-9c0d-71cf-8c9e-69c6645b89ee&quot;,
            &quot;name&quot;: &quot;Дополнительный офис &laquo;Первомайская&raquo;&quot;,
            &quot;address&quot;: &quot;Первомайская ул., д.77, Москва&quot;,
            &quot;lat&quot;: 55.793728,
            &quot;lon&quot;: 37.800712,
            &quot;type&quot;: 2,
            &quot;underground&quot;: {
                &quot;colors&quot;: [
                    &quot;#ffffff&quot;,
                    &quot;#000000&quot;,
                    &quot;#fff000&quot;
                ],
                &quot;v&quot;: &quot;Первомайская&quot;
            },
            &quot;tags&quot;: {
                &quot;t&quot;: &quot;&quot;,
                &quot;v&quot;: [
                    &quot;Юр. лица&quot;,
                    &quot;Снятие&quot;,
                    &quot;Внесение&quot;
                ]
            },
            &quot;working_time&quot;: {
                &quot;t&quot;: &quot;Открыто до 19:00&quot;,
                &quot;s&quot;: &quot;open&quot;
            }
        },
        {
            &quot;id&quot;: &quot;0197ab19-9c76-73c2-b7fa-cfa608dc71e0&quot;,
            &quot;name&quot;: &quot;(обслуживание розничных клиентов временно не осуществляется, сейфы по предв. записи) Головной офис\n                ЮниКредит Банка\n            &quot;,
            &quot;address&quot;: &quot;Пречистенская набережная, д. 9, Москва&quot;,
            &quot;lat&quot;: 55.7373036,
            &quot;lon&quot;: 37.6022125,
            &quot;type&quot;: 2,
            &quot;underground&quot;: {
                &quot;colors&quot;: [
                    &quot;#ffffff&quot;,
                    &quot;#000000&quot;,
                    &quot;#fff000&quot;
                ],
                &quot;v&quot;: &quot;Парк Культуры&quot;
            },
            &quot;tags&quot;: {
                &quot;t&quot;: &quot;&quot;,
                &quot;v&quot;: [
                    &quot;Юр. лица&quot;,
                    &quot;Снятие&quot;,
                    &quot;Внесение&quot;,
                    &quot;Физ. лица&quot;
                ]
            },
            &quot;working_time&quot;: {
                &quot;t&quot;: &quot;Сегодня не работает&quot;,
                &quot;s&quot;: &quot;closed&quot;
            }
        },
        {
            &quot;id&quot;: &quot;0197ab19-9e52-73ca-8b6e-9ca71998826c&quot;,
            &quot;name&quot;: &quot;Дополнительный офис &laquo;Маршала Жукова&raquo;&quot;,
            &quot;address&quot;: &quot;Маршала Жукова пр-т, д.30, Москва&quot;,
            &quot;lat&quot;: 55.776307,
            &quot;lon&quot;: 37.4746358,
            &quot;type&quot;: 2,
            &quot;underground&quot;: {
                &quot;colors&quot;: [
                    &quot;#ffffff&quot;,
                    &quot;#000000&quot;,
                    &quot;#fff000&quot;
                ],
                &quot;v&quot;: &quot;Хорошёво&quot;
            },
            &quot;tags&quot;: {
                &quot;t&quot;: &quot;&quot;,
                &quot;v&quot;: [
                    &quot;Юр. лица&quot;,
                    &quot;Снятие&quot;,
                    &quot;Внесение&quot;
                ]
            }
        },
        {
            &quot;id&quot;: &quot;0197ab19-9d1a-7273-b150-990d940a6362&quot;,
            &quot;name&quot;: &quot;Дополнительный офис &laquo;Алексеевская&raquo;&quot;,
            &quot;address&quot;: &quot;Проспект Мира, д. 97, Москва&quot;,
            &quot;lat&quot;: 55.8094024,
            &quot;lon&quot;: 37.636365,
            &quot;type&quot;: 2,
            &quot;underground&quot;: {
                &quot;colors&quot;: [
                    &quot;#ffffff&quot;,
                    &quot;#000000&quot;,
                    &quot;#fff000&quot;
                ],
                &quot;v&quot;: &quot;Алексеевская&quot;
            },
            &quot;tags&quot;: {
                &quot;t&quot;: &quot;&quot;,
                &quot;v&quot;: [
                    &quot;Юр. лица&quot;,
                    &quot;Снятие&quot;,
                    &quot;Внесение&quot;
                ]
            }
        },
        {
            &quot;id&quot;: &quot;0197ab19-9d31-713d-b85d-983e92a8b413&quot;,
            &quot;name&quot;: &quot;Дополнительный офис &laquo;Аэропорт&raquo;&quot;,
            &quot;address&quot;: &quot;Ленинградский пр-т, д. 44, Москва&quot;,
            &quot;lat&quot;: 55.7947796,
            &quot;lon&quot;: 37.5468331,
            &quot;type&quot;: 2,
            &quot;underground&quot;: {
                &quot;colors&quot;: [
                    &quot;#ffffff&quot;,
                    &quot;#000000&quot;,
                    &quot;#fff000&quot;
                ],
                &quot;v&quot;: &quot;Аэропорт, Динамо&quot;
            },
            &quot;tags&quot;: {
                &quot;t&quot;: &quot;&quot;,
                &quot;v&quot;: [
                    &quot;Юр. лица&quot;,
                    &quot;Снятие&quot;,
                    &quot;Внесение&quot;
                ]
            }
        },
        {
            &quot;id&quot;: &quot;0197ab19-9d3c-7048-8628-3ead787c0727&quot;,
            &quot;name&quot;: &quot;Дополнительный офис &laquo;Большая Грузинская&raquo;&quot;,
            &quot;address&quot;: &quot;Большая Грузинская ул., д.58-60., Москва&quot;,
            &quot;lat&quot;: 55.7716587,
            &quot;lon&quot;: 37.5844566,
            &quot;type&quot;: 2,
            &quot;underground&quot;: {
                &quot;colors&quot;: [
                    &quot;#ffffff&quot;,
                    &quot;#000000&quot;,
                    &quot;#fff000&quot;
                ],
                &quot;v&quot;: &quot;Белорусская&quot;
            },
            &quot;tags&quot;: {
                &quot;t&quot;: &quot;&quot;,
                &quot;v&quot;: [
                    &quot;Юр. лица&quot;,
                    &quot;Снятие&quot;,
                    &quot;Внесение&quot;
                ]
            }
        },
        {
            &quot;id&quot;: &quot;0197ab19-9d46-71b4-882c-0397d8b3e247&quot;,
            &quot;name&quot;: &quot;Дополнительный офис &laquo;Звенигородский&raquo;&quot;,
            &quot;address&quot;: &quot;Звенигородское ш., д.3А, стр.1, Москва&quot;,
            &quot;lat&quot;: 55.763547,
            &quot;lon&quot;: 37.55743,
            &quot;type&quot;: 2,
            &quot;underground&quot;: {
                &quot;colors&quot;: [
                    &quot;#ffffff&quot;,
                    &quot;#000000&quot;,
                    &quot;#fff000&quot;
                ],
                &quot;v&quot;: &quot;Улица 1905 года&quot;
            },
            &quot;tags&quot;: {
                &quot;t&quot;: &quot;&quot;,
                &quot;v&quot;: [
                    &quot;Юр. лица&quot;,
                    &quot;Физ. лица&quot;
                ]
            }
        },
        {
            &quot;id&quot;: &quot;0197ab19-9d52-7209-99dd-52fbb55e5775&quot;,
            &quot;name&quot;: &quot;Дополнительный офис &laquo;Казачий&raquo;&quot;,
            &quot;address&quot;: &quot;1-й Казачий переулок, д. 9/1, Москва&quot;,
            &quot;lat&quot;: 55.7347337,
            &quot;lon&quot;: 37.6216248,
            &quot;type&quot;: 2,
            &quot;underground&quot;: {
                &quot;colors&quot;: [
                    &quot;#ffffff&quot;,
                    &quot;#000000&quot;,
                    &quot;#fff000&quot;
                ],
                &quot;v&quot;: &quot;Полянка&quot;
            },
            &quot;tags&quot;: {
                &quot;t&quot;: &quot;&quot;,
                &quot;v&quot;: [
                    &quot;Юр. лица&quot;,
                    &quot;Снятие&quot;,
                    &quot;Внесение&quot;
                ]
            }
        }
    ]
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-v1-atm-office-by-filter" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-v1-atm-office-by-filter"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-atm-office-by-filter"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-atm-office-by-filter" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-atm-office-by-filter">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-v1-atm-office-by-filter" data-method="POST"
      data-path="api/v1/atm-office/by-filter"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-atm-office-by-filter', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-atm-office-by-filter"
                    onclick="tryItOut('POSTapi-v1-atm-office-by-filter');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-atm-office-by-filter"
                    onclick="cancelTryOut('POSTapi-v1-atm-office-by-filter');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-atm-office-by-filter"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/atm-office/by-filter</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>locale</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="locale"                data-endpoint="POSTapi-v1-atm-office-by-filter"
               value="ru"
               data-component="header">
    <br>
<p>Example: <code>ru</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-CSRF-TOKEN</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-CSRF-TOKEN"                data-endpoint="POSTapi-v1-atm-office-by-filter"
               value="qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1"
               data-component="header">
    <br>
<p>Example: <code>qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-atm-office-by-filter"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-atm-office-by-filter"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>t</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="t[0]"                data-endpoint="POSTapi-v1-atm-office-by-filter"
               data-component="body">
        <input type="text" style="display: none"
               name="t[1]"                data-endpoint="POSTapi-v1-atm-office-by-filter"
               data-component="body">
    <br>
<p>Тип. (atms - банкоматы, offices - отделения, available - доступные отделения и банкоматы)</p>
Must be one of:
<ul style="list-style-type: square;"><li><code>atms</code></li> <li><code>offices</code></li> <li><code>available</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>v</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
                <input type="text" style="display: none"
                              name="v[0]"                data-endpoint="POSTapi-v1-atm-office-by-filter"
               data-component="body">
        <input type="text" style="display: none"
               name="v[1]"                data-endpoint="POSTapi-v1-atm-office-by-filter"
               data-component="body">
    <br>
<p>Значения (value) из фильтра.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
        <details>
            <summary style="padding-bottom: 10px;">
                <b style="line-height: 2;"><code>c</code></b>&nbsp;&nbsp;
<small>object</small>&nbsp;
 &nbsp;
<br>
<p>Координаты верхней левой точки и нижней правой</p>
            </summary>
                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>tl</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="c.tl[0]"                data-endpoint="POSTapi-v1-atm-office-by-filter"
               data-component="body">
        <input type="text" style="display: none"
               name="c.tl[1]"                data-endpoint="POSTapi-v1-atm-office-by-filter"
               data-component="body">
    <br>
<p>Координаты верхней левой точки</p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>br</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="c.br[0]"                data-endpoint="POSTapi-v1-atm-office-by-filter"
               data-component="body">
        <input type="text" style="display: none"
               name="c.br[1]"                data-endpoint="POSTapi-v1-atm-office-by-filter"
               data-component="body">
    <br>
<p>Координаты нижней правой точки</p>
                    </div>
                                    </details>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-v1-atm-office--uuid-">[Atm offices] Получает детальную информацию точки</h2>

<p>
</p>

<p>Запришвать при клике на детальную карточку в списке и на карте для вывода детальной информации.  data.type: 1 - atms (Банкоматы), 2 - offices (Офисы). Заголовки locale и X-CSRF-TOKEN необходимо передавать всегда, найти их можно в <head> страницы</p>

<span id="example-requests-GETapi-v1-atm-office--uuid-">
<blockquote>Example request:</blockquote>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/v1/atm-office/6ff8f7f6-1eb3-3525-be4a-3932c805afed"
);

const headers = {
    "locale": "ru",
    "X-CSRF-TOKEN": "qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1",
    "Accept": "application/json",
    "Content-Type": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/v1/atm-office/6ff8f7f6-1eb3-3525-be4a-3932c805afed';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'locale' =&gt; 'ru',
            'X-CSRF-TOKEN' =&gt; 'qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1',
            'Accept' =&gt; 'application/json',
            'Content-Type' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/v1/atm-office/6ff8f7f6-1eb3-3525-be4a-3932c805afed" \
    --header "locale: ru" \
    --header "X-CSRF-TOKEN: qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1" \
    --header "Accept: application/json" \
    --header "Content-Type: application/json"</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-atm-office--uuid-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: {
        &quot;id&quot;: &quot;0197ab0e-181d-71b8-bc29-e2ad9ba9cb7f&quot;,
        &quot;name&quot;: &quot;Банкомат ВТБ (ПАО)&quot;,
        &quot;address&quot;: &quot;г. Москва, ул. Митинская, д. 36, корп. 2&quot;,
        &quot;description&quot;: &quot;ДО &laquo;Митино&raquo; (г. Москва)\n                Внутри отделения&quot;,
        &quot;lat&quot;: 55.847073,
        &quot;lon&quot;: 37.362154,
        &quot;type&quot;: 1,
        &quot;partner&quot;: {
            &quot;icons&quot;: {
                &quot;main&quot;: &quot;main-icon-from-sprite&quot;,
                &quot;point&quot;: &quot;point-icon-from-sprite&quot;
            },
            &quot;v&quot;: &quot;ВТБ&quot;
        },
        &quot;underground&quot;: {
            &quot;colors&quot;: [
                &quot;#ffffff&quot;,
                &quot;#000000&quot;,
                &quot;#fff000&quot;
            ],
            &quot;v&quot;: &quot;Улица 1905 года&quot;
        },
        &quot;services&quot;: {
            &quot;t&quot;: &quot;Услуги&quot;,
            &quot;v&quot;: [
                &quot;Депозитарий&quot;,
                &quot;NFC&quot;
            ]
        },
        &quot;currency&quot;: {
            &quot;t&quot;: &quot;Валюты&quot;,
            &quot;v&quot;: [
                &quot;Рубли&quot;
            ]
        },
        &quot;working_text&quot;: &quot;Пн-Пт: 10:00-20:00, Сб: 10:00-17:00&quot;,
        &quot;working_time&quot;: {
            &quot;t&quot;: &quot;Откроется в 10:00&quot;,
            &quot;s&quot;: &quot;will_open&quot;
        },
        &quot;schedule&quot;: [
            {
                &quot;label&quot;: &quot;Касса для юридических лиц&quot;,
                &quot;parts&quot;: [
                    &quot;Пн-Чт: 10:30-17:00&quot;,
                    &quot;Пт: 10:30-16:00&quot;
                ]
            },
            {
                &quot;label&quot;: &quot;Касса&quot;,
                &quot;parts&quot;: [
                    &quot;Пн-Чт: 10:30-18:00&quot;,
                    &quot;Пт: 10:30-17:00&quot;
                ]
            },
            {
                &quot;label&quot;: &quot;Обслуживание юридических лиц&quot;,
                &quot;parts&quot;: [
                    &quot;Пн-Чт: 10:00-19:00&quot;,
                    &quot;Пт: 10:00-18:00&quot;
                ]
            },
            {
                &quot;label&quot;: &quot;Обслуживание физических лиц&quot;,
                &quot;parts&quot;: [
                    &quot;Пн-Чт: 10:00-19:00&quot;,
                    &quot;Пт: 10:00-18:00&quot;
                ]
            },
            {
                &quot;label&quot;: &quot;Депозитарий&quot;,
                &quot;parts&quot;: [
                    &quot;Пн-Чт: 10:00-19:00&quot;,
                    &quot;Пт: 10:00-18:00&quot;
                ]
            }
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-atm-office--uuid-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-v1-atm-office--uuid-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-atm-office--uuid-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-atm-office--uuid-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-atm-office--uuid-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-v1-atm-office--uuid-" data-method="GET"
      data-path="api/v1/atm-office/{uuid}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-atm-office--uuid-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-atm-office--uuid-"
                    onclick="tryItOut('GETapi-v1-atm-office--uuid-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-atm-office--uuid-"
                    onclick="cancelTryOut('GETapi-v1-atm-office--uuid-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-atm-office--uuid-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/atm-office/{uuid}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>locale</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="locale"                data-endpoint="GETapi-v1-atm-office--uuid-"
               value="ru"
               data-component="header">
    <br>
<p>Example: <code>ru</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-CSRF-TOKEN</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-CSRF-TOKEN"                data-endpoint="GETapi-v1-atm-office--uuid-"
               value="qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1"
               data-component="header">
    <br>
<p>Example: <code>qTV9U7b85vfMKxpJS0k4YO5qO8gKsHMzpCNNlke1</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-atm-office--uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-atm-office--uuid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uuid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uuid"                data-endpoint="GETapi-v1-atm-office--uuid-"
               value="6ff8f7f6-1eb3-3525-be4a-3932c805afed"
               data-component="url">
    <br>
<p>id элемента из списка точек на карте Example: <code>6ff8f7f6-1eb3-3525-be4a-3932c805afed</code></p>
            </div>
                    </form>

            

        
    </div>
    <div class="dark-box">
                    <div class="lang-selector">
                                                        <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                                                        <button type="button" class="lang-button" data-language-name="php">php</button>
                                                        <button type="button" class="lang-button" data-language-name="bash">bash</button>
                            </div>
            </div>
</div>
</body>
</html>
