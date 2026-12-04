<?php

require_once \dirname(__DIR__) . '/bootstrap.dev.php';

use PhpParser\Node;
use PhpParser\Node\Identifier;
use PhpParser\Node\IntersectionType;
use PhpParser\Node\Name;
use PhpParser\Node\NullableType;
use PhpParser\Node\Param;
use PhpParser\Node\Stmt\Function_;
use PhpParser\Node\UnionType;
use PhpParser\NodeFinder;
use PhpParser\NodeTraverser;
use PhpParser\NodeVisitor\NameResolver;
use PhpParser\ParserFactory;
use PhpParser\PrettyPrinter\Standard;
use Symfony\Component\Finder\Finder;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;

/**
 * @return array<int,array{name:string,content:string}>
 */
function generateClosuresParsePhpDocTags(string $doc): array
{
    $doc = \trim($doc);
    if ($doc === '') {
        return [];
    }

    $lines = generateClosuresDocLines($doc);
    $tags = [];
    $current = null;

    foreach ($lines as $line) {
        $trimmed = \trim($line);

        if ($trimmed === '') {
            $current = null;
            continue;
        }

        if (\preg_match('/^@([A-Za-z0-9_-]+)(?:\s+(.*))?$/s', $trimmed, $m)) {
            if ($current !== null) {
                $tags[] = $current;
            }
            $current = [
                'name'    => \strtolower($m[1]),
                'content' => $m[2] ?? '',
            ];
            continue;
        }

        if ($current !== null) {
            $current['content'] .= ' ' . $trimmed;
        }
    }

    if ($current !== null) {
        $tags[] = $current;
    }

    return $tags;
}

/**
 * @return string[]
 */
function generateClosuresExtractDocLines(string $doc): array
{
    $lines = generateClosuresDocLines($doc);
    $result = [];
    $currentTagIsExcluded = false;

    foreach ($lines as $line) {
        $trimmed = \trim($line);

        if ($trimmed === '') {
            $currentTagIsExcluded = false;
            $result[] = '';
            continue;
        }

        if (\preg_match('/^@([A-Za-z0-9_-]+)\b/', $trimmed, $m)) {
            $currentTagIsExcluded = generateClosuresIsExcludedDocTag($m[1]);

            if (!$currentTagIsExcluded) {
                $result[] = $trimmed;
            }
            continue;
        }

        if ($currentTagIsExcluded) {
            continue;
        }

        $result[] = $trimmed;
    }

    while ($result !== [] && $result[0] === '') {
        \array_shift($result);
    }
    while ($result !== [] && $result[\count($result) - 1] === '') {
        \array_pop($result);
    }

    return $result;
}

function generateClosuresExtractLeadingPhpDocType(string $text): string
{
    $text = \trim($text);
    if ($text === '') {
        return '';
    }

    $chars = generateClosuresSplitChars($text);
    $length = \count($chars);
    $result = '';
    $paren = 0;
    $bracket = 0;
    $brace = 0;
    $angle = 0;
    $quote = null;
    $escape = false;
    $lastSignificant = '';
    $previousWasSpace = false;

    for ($i = 0; $i < $length; $i++) {
        $ch = $chars[$i];

        if ($quote !== null) {
            $result .= $ch;
            if ($escape) {
                $escape = false;
                continue;
            }
            if ($ch === '\\') {
                $escape = true;
                continue;
            }
            if ($ch === $quote) {
                $quote = null;
            }
            $lastSignificant = $ch;
            $previousWasSpace = false;
            continue;
        }

        if ($ch === '"' || $ch === "'") {
            $quote = $ch;
            $result .= $ch;
            $lastSignificant = $ch;
            $previousWasSpace = false;
            continue;
        }

        if (generateClosuresIsWhitespace($ch)) {
            $j = $i;
            while ($j < $length && generateClosuresIsWhitespace($chars[$j])) {
                $j++;
            }
            $next = $j < $length ? $chars[$j] : '';

            $inside = $paren > 0 || $bracket > 0 || $brace > 0 || $angle > 0;
            $nextIsOperator = $next === '|' || $next === '&' || ($next === ':' && $lastSignificant === ')');
            $lastIsOperator = $lastSignificant === '|' || $lastSignificant === '&' || $lastSignificant === ':';

            if ($inside || $nextIsOperator || $lastIsOperator) {
                if (!$previousWasSpace) {
                    $result .= ' ';
                    $previousWasSpace = true;
                }
                $i = $j - 1;
                continue;
            }

            break;
        }

        if ($ch === '(') {
            $paren++;
        } elseif ($ch === ')') {
            $paren = \max(0, $paren - 1);
        } elseif ($ch === '[') {
            $bracket++;
        } elseif ($ch === ']') {
            $bracket = \max(0, $bracket - 1);
        } elseif ($ch === '{') {
            $brace++;
        } elseif ($ch === '}') {
            $brace = \max(0, $brace - 1);
        } elseif ($ch === '<') {
            $angle++;
        } elseif ($ch === '>') {
            $angle = \max(0, $angle - 1);
        }

        $result .= $ch;
        $lastSignificant = $ch;
        $previousWasSpace = false;
    }

    return \trim($result);
}

/**
 * @param array<int,array{name:string,content:string}> $tags
 * @return array<string,string>
 */
function generateClosuresExtractParamTypes(array $tags): array
{
    $types = [];
    $priorities = [];

    foreach ($tags as $tag) {
        if ($tag['name'] === 'phpstan-param') {
            $priority = 3;
        } elseif ($tag['name'] === 'psalm-param') {
            $priority = 2;
        } elseif ($tag['name'] === 'param') {
            $priority = 1;
        } else {
            continue;
        }

        $content = \trim($tag['content']);
        if ($content === '') {
            continue;
        }

        if (\preg_match('/^(.+?)\s+(?:&\s*)?(?:\.\.\.\s*)?\$([A-Za-z_][A-Za-z0-9_]*)\b/s', $content, $m)) {
            $type = \trim($m[1]);
            if ($type === '') {
                continue;
            }
            $name = $m[2];
            if ($priority >= ($priorities[$name] ?? 0)) {
                $types[$name] = $type;
                $priorities[$name] = $priority;
            }
        }
    }

    return $types;
}

/**
 * @param array<int,array{name:string,content:string}> $tags
 * @return string[]
 */
function generateClosuresExtractTemplates(array $tags): array
{
    $templates = [];
    $seen = [];

    foreach ($tags as $tag) {
        if (!\preg_match('/^(?:(?:phpstan|psalm)-)?(template(?:-covariant|-contravariant)?)$/', $tag['name'], $m)) {
            continue;
        }

        $content = \trim($tag['content']);
        if ($content === '') {
            continue;
        }

        $template = '@' . $m[1] . ' ' . $content;
        if (!isset($seen[$template])) {
            $seen[$template] = true;
            $templates[] = $template;
        }
    }

    return $templates;
}

/**
 * @param array<int,array{name:string,content:string}> $tags
 */
function generateClosuresExtractReturnType(array $tags): ?string
{
    $type = null;
    $priority = 0;

    foreach ($tags as $tag) {
        if ($tag['name'] === 'phpstan-return') {
            $currentPriority = 3;
        } elseif ($tag['name'] === 'psalm-return') {
            $currentPriority = 2;
        } elseif ($tag['name'] === 'return') {
            $currentPriority = 1;
        } else {
            continue;
        }

        $returnType = generateClosuresExtractLeadingPhpDocType($tag['content']);
        if ($returnType === '') {
            continue;
        }

        if ($currentPriority >= $priority) {
            $type = $returnType;
            $priority = $currentPriority;
        }
    }

    return $type;
}

function generateClosuresTypeNodeToString(Node $type): string
{
    if ($type instanceof NullableType) {
        return '?' . generateClosuresTypeNodeToString($type->type);
    }

    if ($type instanceof UnionType) {
        return \implode('|', \array_map('generateClosuresTypeNodeToString', $type->types));
    }

    if ($type instanceof IntersectionType) {
        return \implode('&', \array_map('generateClosuresTypeNodeToString', $type->types));
    }

    if ($type instanceof Name) {
        return $type->toCodeString();
    }

    if ($type instanceof Identifier) {
        return $type->name;
    }

    return '';
}

function generateClosuresParamToString(Param $param, ?string $docType): string
{
    $pretty = new Standard;
    $type = '';

    if ($docType !== null && \trim($docType) !== '') {
        $type = \trim($docType);
    } elseif ($param->type !== null) {
        $type = generateClosuresTypeNodeToString($param->type);
    }

    $code = '';
    if ($type !== '') {
        $code .= $type . ' ';
    }
    if ($param->byRef) {
        $code .= '&';
    }
    if ($param->variadic) {
        $code .= '...';
    }
    $code .= '$' . $param->var->name;

    if ($param->default !== null) {
        $code .= ' = ' . $pretty->prettyPrintExpr($param->default);
    }

    return $code;
}

/**
 * @param array<string,string> $docParamTypes
 * @return string
 */
function extractFunctionSignature(Function_ $node, array $docParamTypes = [], ?string $docReturnType = null): string
{
    $params = [];

    foreach ($node->params as $param) {
        $paramName = $param->var->name;
        $params[] = generateClosuresParamToString(
            $param,
            $docParamTypes[$paramName] ?? null
        );
    }

    $return = '';
    if ($docReturnType !== null && \trim($docReturnType) !== '') {
        $return = ': ' . \trim($docReturnType);
    } elseif ($node->returnType !== null) {
        $return = ': ' . generateClosuresTypeNodeToString($node->returnType);
    }

    return \sprintf('function %s(%s)%s', $node->name, \implode(', ', $params), $return);
}

/**
 * @param string $signature
 * @return string
 */
function toClosureSignature(string $signature): string
{
    return (string) \preg_replace('#^function\s+[^\s(]+#', '\\Closure', $signature);
}

/**
 * @return string[]
 */
function generateClosuresDocLines(string $doc): array
{
    $doc = \trim($doc);
    if ($doc === '') {
        return [];
    }

    $lines = \preg_split('/\R/u', $doc);
    if ($lines === false) {
        $lines = \preg_split('/\R/', $doc) ?: [];
    }

    $result = [];
    foreach ($lines as $line) {
        $line = (string) \preg_replace('#^\s*/\*\*\s*#', '', $line);
        $line = (string) \preg_replace('#\s*\*/\s*$#', '', $line);
        $line = (string) \preg_replace('#^\s*\*\s?#', '', $line);
        $result[] = $line;
    }

    return $result;
}

function generateClosuresIsExcludedDocTag(string $tagName): bool
{
    // TODO убарть regex, использовать регистронезависимые подстроки
    // @phpstan-assert-if-true
    // @phpstan-assert-if-false
    // @psalm-assert-if-true
    // @psalm-assert-if-false
    return (bool) \preg_match(
        '/^(?:'
            . '(?:(?:phpstan|psalm)-)?(?:param|param-out|return|template(?:-covariant|-contravariant)?)'
            . '|(?:(?:phpstan|psalm)-assert(?:-if-(?:true|false))?)'
            . '|(?:(?:phpstan|psalm)-(?:self|this)-out)'
            . '|(?:(?:phpstan|psalm)-if-this-is)'
            . ')$/',
        \strtolower($tagName)
    );
}

/**
 * @return string[]
 */
function generateClosuresSplitChars(string $text): array
{
    $chars = \preg_split('//u', $text, -1, \PREG_SPLIT_NO_EMPTY);
    if ($chars === false) {
        return $text === '' ? [] : \str_split($text);
    }

    return $chars;
}

function generateClosuresIsWhitespace(string $char): bool
{
    return $char !== '' && \preg_match('/^\s$/u', $char) === 1;
}

$links = include __DIR__ . '/links.php';
$parser = (new ParserFactory())->createForHostVersion();
$traverser = new NodeTraverser;
$traverser->addVisitor(new NameResolver);
$nodeFinder = new NodeFinder;

$twig = new Environment(
    new FilesystemLoader(\DIR_ROOT . '/files/template'),
    [
        'cache'            => \DIR_ROOT . '/files/cache',
        'auto_reload'      => true,
        'strict_variables' => true,
    ]
);

$pathToClosureDir = \DIR_ROOT . '/src/Closure';

if (!\is_dir($pathToClosureDir)) {
    \mkdir($pathToClosureDir, 0777, true);
}

foreach ((new Finder())->files()->in($pathToClosureDir)->name('*.php') as $file) {
    $filePath = $file->getRealPath();
    if ($filePath === false) {
        continue;
    }
    \unlink($filePath);
    \clearstatcache(false, $filePath);
}

foreach ($links as $link) {
    $methods = [];

    if (!\is_dir($link['path'])) {
        continue;
    }

    foreach ((new Finder())->files()->in($link['path'])->name('*.php')->sortByName() as $file) {
        $fileFunc = $file->getRealPath();
        if ($fileFunc === false) {
            continue;
        }

        $code = \file_get_contents($fileFunc);
        if ($code === false) {
            continue;
        }

        if (\strpos($code, '@skip_build') !== false || \strpos($code, '@build_skip') !== false) {
            continue;
        }

        try {
            $ast = $parser->parse($code);
        } catch (\Throwable $e) {
            continue;
        }

        if ($ast === null) {
            continue;
        }

        $ast = $traverser->traverse($ast);
        $func = $nodeFinder->findFirstInstanceOf($ast, Function_::class);
        unset($ast);

        if ($func === null) {
            continue;
        }

        $nameFunc = $func->name->name;
        if (\strpos($nameFunc, '__') === 0) {
            continue;
        }

        $doc = $func->getDocComment();
        if ($doc === null) {
            $doc = '';
        } elseif (!\is_string($doc)) {
            $doc = $doc->getText();
        }

        $tags = generateClosuresParsePhpDocTags($doc);
        $docParamTypes = generateClosuresExtractParamTypes($tags);
        $docReturnType = generateClosuresExtractReturnType($tags);
        $templates = generateClosuresExtractTemplates($tags);

        $signature = extractFunctionSignature($func, $docParamTypes, $docReturnType);
        $closureSignature = toClosureSignature($signature);
        $docLines = \array_merge(
            generateClosuresExtractDocLines($doc),
            $templates,
            ['@return ' . $closureSignature]
        );

        $methods[$nameFunc] = [
            'closure_signature' => $closureSignature,
            'doc_lines'         => $docLines,
        ];
    }

    if ($methods === []) {
        continue;
    }

    \file_put_contents(
        \sprintf('%s/%s.php', $pathToClosureDir, $link['nameClass']),
        $twig->render('closure.twig', [
            'link'    => $link,
            'methods' => $methods,
        ])
    );
}

echo "Closure proxies generated into src/Closure/
";
