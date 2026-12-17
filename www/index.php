<?php

$a = get_a();
$defined = ['yes', 'no'];
$db = null;

// Preserve the existing answer table and historical counts.
try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    if (is_local()) {
        $db = new mysqli('localhost', 'root', null, 'mu');
    } else {
        $config = @parse_ini_file(dirname(__DIR__) . '/config.ini');
        if (!is_array($config) || !isset($config['database_username'], $config['database_password'])) {
            throw new RuntimeException('Answer database configuration unavailable.');
        }
        $db = new mysqli('db.acjs.net', $config['database_username'], $config['database_password'], 'acjs');
    }
    $db->set_charset('utf8mb4');
} catch (Throwable $error) {
    $db = null;
    error_log('Answer database unavailable.');
}

if ($db !== null && $a !== '') {
    try {
        $statement = $db->prepare('INSERT INTO `answer` (`created`, `a`, `server`) VALUES (?, ?, ?)');
        $created = time();
        // Keep the existing schema without collecting request metadata.
        $metadata = serialize([]);
        $statement->bind_param('iss', $created, $a, $metadata);
        $statement->execute();
        $statement->close();
    } catch (Throwable $error) {
        error_log('Answer recording unavailable.');
    }
}

function answer_base(): string
{
    $directory = trim(dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'), '/');
    return $directory === '' || $directory === '.' ? '/' : '/' . $directory . '/';
}

function get_a(): string
{
    $path = explode('?', $_SERVER['REQUEST_URI'] ?? '/', 2)[0];
    $base = answer_base();
    return str_starts_with($path, $base) ? strtolower(ltrim(substr($path, strlen($base)), '/')) : '';
}

function escape_html(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function answer_href(string $answer): string
{
    return escape_html(answer_base() . implode('/', array_map(static function ($part) {
        return rawurlencode(rawurldecode($part));
    }, explode('/', ltrim($answer, '/')))));
}

function get_n(string $answer): string
{
    global $db;
    if ($db === null) {
        return '—';
    }

    try {
        $statement = $db->prepare('SELECT COUNT(*) AS n FROM `answer` WHERE `a` = ?');
        $statement->bind_param('s', $answer);
        $statement->execute();
        $statement->bind_result($count);
        $result = $statement->fetch() ? (string) $count : '—';
        $statement->close();
        return $result;
    } catch (Throwable $error) {
        error_log('Answer count unavailable.');
        return '—';
    }
}

function is_local(): bool
{
    return isset($_SERVER['SERVER_ADDR']) && in_array($_SERVER['SERVER_ADDR'], ['::1', '127.0.0.1'], true);
}

$r = '<!DOCTYPE html>';
$r .= '<html dir="ltr" lang="en">';
$r .= '<head>';
$r .= '<meta charset="utf-8">';
$r .= '<meta name="description" content="A question. By Alexander Christiaan Jacob, 2012.">';
$r .= '<meta name="twitter:card" content="summary">';
$r .= '<meta name="twitter:creator" content="@ACJ">';
$r .= '<meta name="viewport" content="initial-scale=1.0, width=device-width">';
$r .= '<meta property="fb:admins" content="509248955">';
$r .= '<meta property="og:description" content="A question. By Alexander Christiaan Jacob, 2012.">';
$r .= '<meta property="og:image" content="https://mimesia.net/apple-touch-icon.png">';
$r .= '<meta property="og:title" content="Are you going to answer this question with yes or no?">';
$r .= '<meta property="og:type" content="website">';
$r .= '<meta property="og:url" content="https://areyougoingtoanswerthisquestionwithyesorno.com/">';
$r .= '<title>Are you going to answer this question with yes or no?</title>';
$r .= '<link rel="apple-touch-icon-precomposed" href="https://mimesia.net/apple-touch-icon.png">';
$r .= '<link rel="author" href="https://alexanderchristiaanjacob.com/" title="Alexander Christiaan Jacob">';
$r .= '<link rel="canonical" href="https://areyougoingtoanswerthisquestionwithyesorno.com/">';
$r .= '<link rel="shortcut icon" href="https://mimesia.com/favicon.ico">';
$r .= '<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Tulpen+One">';
$r .= '<style>';
$r .= '*{border:0;font-size:1em;margin:0;padding:0;text-decoration:none}';
$r .= 'a{color:#36f;display:block;height:100%;width:100%}';
$r .= 'body,html{height:100%}';
$r .= 'h1{font-size:4.5em;line-height:.75;padding:.75em;text-align:center}';
$r .= 'html{background:#fff;font:normal 100%/1.5 \'Tulpen One\',sans-serif;text-rendering:optimizelegibility}';
$r .= 'li{display:block;float:left;height:100%;text-align:center;width:50%}';
$r .= 'section{display:block;height:50%}';
$r .= 'ul{height:100%}';
$r .= 'a:hover{background:#000;color:#fff}';
$r .= 'a:focus-visible{outline:2px solid currentColor;outline-offset:-4px}';
$r .= 'li{overflow-wrap:anywhere;min-width:0}';
$r .= '.a{display:block;font-size:9em;line-height:.75;padding:.375em .375em 0 .375em}';
$r .= '.active a{background:#000;color:#fff}';
$r .= '.n{display:block;font-size:4.5em;line-height:.75;padding:.375em .375em 0 .375em}';
$r .= '.three .no,.three .yes{width:25%}';
$r .= '#a{height:50%}';
$r .= '@media(max-width:40em),(max-height:35em){section{height:auto;min-height:50vh}#a{height:auto}ul{display:flex;height:auto;min-height:50vh}li{float:none;height:auto}h1{font-size:clamp(2em,8vw,4.5em)}.a{font-size:clamp(2.5em,12vw,9em)}.n{font-size:clamp(1.5em,7vw,4.5em)}.a,.n{padding:.375em .125em 0}}';
$r .= '</style>';
$r .= '</head>';
$r .= '<body>';
$r .= '<section id="q">';
$r .= '<h1>Are you going to answer this question with yes or no?</h1>';
$r .= '</section>';
$r .= '<div id="a">';
if ($a !== '' && !in_array($a, $defined, true))
{
    $r .= '<ul class="three">';
    $r .= '<li class="active"><a href="' . answer_href($a) . '" aria-current="true"><span class="a">' . escape_html(rawurldecode($a)) . '</span>';
    $r .= '<span class="n">(' . get_n($a) . ')</span></a></li>';
    $r .= '<li class="yes"><a href="' . answer_href('yes') . '"><span class="a">Yes</span><span class="n">(' . get_n('Yes') . ')</span></a></li>';
    $r .= '<li class="no"><a href="' . answer_href('no') . '"><span class="a">No</span><span class="n">(' . get_n('No') . ')</span></a></li>';
    $r .= '</ul>';
}
else
{
    $r .= '<ul class="two">';
    $r .= '<li class="' . ($a === 'yes' ? 'active ' : '') . 'yes"><a href="' . answer_href('yes') . '"' . ($a === 'yes' ? ' aria-current="true"' : '') . '>';
    $r .= '<span class="a">Yes</span><span class="n">(' . get_n('Yes') . ')</span></a></li>';
    $r .= '<li class="' . ($a === 'no' ? 'active ' : '') . 'no"><a href="' . answer_href('no') . '"' . ($a === 'no' ? ' aria-current="true"' : '') . '>';
    $r .= '<span class="a">No</span><span class="n">(' . get_n('No') . ')</span></a></li>';
    $r .= '</ul>';
}
$r .= '</div>';
$r .= '</body>';
$r .= '</html>';

header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');

echo $r;
