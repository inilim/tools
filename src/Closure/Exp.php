<?php

namespace Inilim\Tool\Closure;

use Inilim\Tool\Exp as _Exp;

/**
 * Generated typed closure accessors for \Inilim\Tool\Exp.
 */
final class Exp
{
    /**
     * @author inilim
     * as implode();
     * @return \Closure(mixed[] $array, string $separator = '', array $typeAs = []): string
     */
    static function arrJoin(): \Closure
    {
        $closure = _Exp::__asClosure('arrJoin');
        /** @var \Closure(mixed[] $array, string $separator = '', array $typeAs = []): string $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @return \Closure(object $value): bool
     */
    static function closeResObjJsonSqlite(): \Closure
    {
        $closure = _Exp::__asClosure('closeResObjJsonSqlite');
        /** @var \Closure(object $value): bool $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @return \Closure(string $text): array
     */
    static function defineLang(): \Closure
    {
        $closure = _Exp::__asClosure('defineLang');
        /** @var \Closure(string $text): array $closure */
        return $closure;
    }

    /**
     * @todo tests
     * Переводим буквенное представление столбца в числовое
     * @return \Closure(string $col): int
     */
    static function excelColCharToNum(): \Closure
    {
        $closure = _Exp::__asClosure('excelColCharToNum');
        /** @var \Closure(string $col): int $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @todo tests
     * TODO переделать
     * @ext zip
     * @return \Closure(string|\ZipArchive $pathToFileOrZip, string $sheetId): ?array
     */
    static function excelExtractSheetToTmpFile(): \Closure
    {
        $closure = _Exp::__asClosure('excelExtractSheetToTmpFile');
        /** @var \Closure(string|\ZipArchive $pathToFileOrZip, string $sheetId): ?array $closure */
        return $closure;
    }

    /**
     * @author deepseek
     * @todo tests
     * @return \Closure(string $range): \Generator
     */
    static function excelGenerateCellRange(): \Closure
    {
        $closure = _Exp::__asClosure('excelGenerateCellRange');
        /** @var \Closure(string $range): \Generator $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @todo tests
     * @psalm-import-type TYPE_ZIP_STAT_ITEM from \TypeZip
     * @ext zip
     * @return \Closure(string|\ZipArchive $pathToFileOrZip, string $sheetId)
     */
    static function excelGetResourceSheetById(): \Closure
    {
        $closure = _Exp::__asClosure('excelGetResourceSheetById');
        /** @var \Closure(string|\ZipArchive $pathToFileOrZip, string $sheetId) $closure */
        return $closure;
    }

    /**
     * @psalm-import-type Param_1_excelGetSheetsInfo from \TypeExp
     * @author inilim
     * @todo tests
     * @ext zip
     * @return \Closure(string|\ZipArchive $pathToFileOrZip): ?array
     */
    static function excelGetSheetsInfo(): \Closure
    {
        $closure = _Exp::__asClosure('excelGetSheetsInfo');
        /** @var \Closure(string|\ZipArchive $pathToFileOrZip): ?array $closure */
        return $closure;
    }

    /**
     * INFO быстрый парсинг, но больше потребление памяти
     * @author inilim
     * @todo tests
     * @psalm-import-type TYPE_ZIP_STAT_ITEM from \TypeZip
     * @psalm-import-type Cell_excelReadCellsBySheetId from \TypeExp
     * @ext dom zip
     * @return \Closure(string|\ZipArchive $pathToFileOrZip, string $sheetId, int $offset = 0): ?\Generator
     */
    static function excelReadCellsBySheetId(): \Closure
    {
        $closure = _Exp::__asClosure('excelReadCellsBySheetId');
        /** @var \Closure(string|\ZipArchive $pathToFileOrZip, string $sheetId, int $offset = 0): ?\Generator $closure */
        return $closure;
    }

    /**
     * INFO Используем расширение xmlreader, не потребляет память, но скорость �
     * уже по сравнению с excelReadCellsBySheetId()
     * INFO PHP7.4 100_000 записей примерно 2 минуты PHP8.4 1.5 минуты
     * @author inilim
     * @todo tests
     * @psalm-import-type TYPE_ZIP_STAT_ITEM from \TypeZip
     * @psalm-import-type Cell_excelReadCellsBySheetId_m2 from \TypeExp
     * @psalm-import-type DataCell_excelReadCellsBySheetId_m2 from \TypeExp
     * @ext xmlreader zip
     * @return \Closure(string|\ZipArchive $pathToFileOrZip, string $sheetId, int $offset = 0): ?\Generator
     */
    static function excelReadCellsBySheetId_m2(): \Closure
    {
        $closure = _Exp::__asClosure('excelReadCellsBySheetId_m2');
        /** @var \Closure(string|\ZipArchive $pathToFileOrZip, string $sheetId, int $offset = 0): ?\Generator $closure */
        return $closure;
    }

    /**
     * @ext zip
     * @return \Closure($pathToFileOrZip): int
     */
    static function excelRemoveTmpFiles(): \Closure
    {
        $closure = _Exp::__asClosure('excelRemoveTmpFiles');
        /** @var \Closure($pathToFileOrZip): int $closure */
        return $closure;
    }

    /**
     * @author stevebauman <https://github.com/stevebauman>
     * Extract values from the haystack using the given template pattern.
     * @return \Closure(string $haystack, string $pattern)
     */
    static function extract(): \Closure
    {
        $closure = _Exp::__asClosure('extract');
        /** @var \Closure(string $haystack, string $pattern) $closure */
        return $closure;
    }

    /**
     * @author shaedrich <https://github.com/shaedrich>
     * Formats the input string accodring to the pattern passed in.
     * @return \Closure(string $string, string $pattern)
     */
    static function formatByPattern(): \Closure
    {
        $closure = _Exp::__asClosure('formatByPattern');
        /** @var \Closure(string $string, string $pattern) $closure */
        return $closure;
    }

    /**
     * @author nette/utils
     * @author inilim
     * Looks for a string from possibilities that is most similar to value, but not the same (for 8-bit encoding).
     * @return \Closure(string[] $possibilities, string $value)
     */
    static function getSuggestionLevenshtein(): \Closure
    {
        $closure = _Exp::__asClosure('getSuggestionLevenshtein');
        /** @var \Closure(string[] $possibilities, string $value) $closure */
        return $closure;
    }

    /**
     * Хеширование файла на основе размера файла, начала содержимого и конца, экспериментальная альтернатива функции hash_file, дабы ускорить �
     * еширование больши�
     * файлов
     * @author inilim
     * @throws \InvalidArgumentException
     * @throws \Exception
     * @return \Closure(string $algo, string $pathToFile, int $byteStart = 1024, int $byteEnd = 1024, bool $binary = false): string
     */
    static function hashFile(): \Closure
    {
        $closure = _Exp::__asClosure('hashFile');
        /** @var \Closure(string $algo, string $pathToFile, int $byteStart = 1024, int $byteEnd = 1024, bool $binary = false): string $closure */
        return $closure;
    }

    /**
     * @author guzzle/guzzle
     * @author inilim
     * Parses an array of header lines into an associative array of headers.
     * @return \Closure(iterable $lines): array
     */
    static function headersFromLines(): \Closure
    {
        $closure = _Exp::__asClosure('headersFromLines');
        /** @var \Closure(iterable $lines): array $closure */
        return $closure;
    }

    /**
     * @author Ashot1995 <https://github.com/Ashot1995>
     * @author inilim
     * @ext mbstring
     * @return \Closure(string $value, string $separator = '')
     */
    static function initials(): \Closure
    {
        $closure = _Exp::__asClosure('initials');
        /** @var \Closure(string $value, string $separator = '') $closure */
        return $closure;
    }

    /**
     * @author princejohnsantillan <https://github.com/princejohnsantillan>
     * Interpolate placeholders in a string with mapped values.
     * @return \Closure(string $string, array $map, bool $preserveMissing = true, string $pattern = '/{{\s*(\w+)\s*}}/'): string
     */
    static function interpolate(): \Closure
    {
        $closure = _Exp::__asClosure('interpolate');
        /** @var \Closure(string $string, array $map, bool $preserveMissing = true, string $pattern = '/{{\s*(\w+)\s*}}/'): string $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @psalm-assert-if-true object $value
     * @phpstan-assert-if-true object $value
     * проверяет что обьект является ресурсным для методов ***ViaSqlite();
     * @return \Closure($value): bool
     */
    static function isResObjJsonSqlite(): \Closure
    {
        $closure = _Exp::__asClosure('isResObjJsonSqlite');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * Значительно экономит ОЗУ, но медленее чем json_decode() minimum sqlite version 3.42.0
     * @see https://sqlite.org/json1.html#jerr
     * @author inilim
     * @todo tests
     * @ext PDO pdo_sqlite
     * @return \Closure(string $json): ?int
     */
    static function jsonErrorPositionViaSqlite(): \Closure
    {
        $closure = _Exp::__asClosure('jsonErrorPositionViaSqlite');
        /** @var \Closure(string $json): ?int $closure */
        return $closure;
    }

    /**
     * @author inilim
     * Значительно экономит ОЗУ, но медленее чем json_decode()
     * @see https://sqlite.org/json1.html#jex
     * @ext PDO pdo_sqlite
     * @throws \InvalidArgumentException
     * @return \Closure(string $json, string|string[] $pattern): mixed
     */
    static function jsonExtractViaSqlite(): \Closure
    {
        $closure = _Exp::__asClosure('jsonExtractViaSqlite');
        /** @var \Closure(string $json, string|string[] $pattern): mixed $closure */
        return $closure;
    }

    /**
     * @author inilim
     * Значительно экономит ОЗУ, но медленее чем json_decode()
     * @see https://sqlite.org/json1.html#jarraylen
     * @ext PDO pdo_sqlite
     * @throws \InvalidArgumentException
     * @return \Closure(string $json, string $pattern = null): ?int
     */
    static function jsonLengthViaSqlite(): \Closure
    {
        $closure = _Exp::__asClosure('jsonLengthViaSqlite');
        /** @var \Closure(string $json, string $pattern = null): ?int $closure */
        return $closure;
    }

    /**
     * Значительно экономит ОЗУ, но медленее чем json_decode()
     * @see https://sqlite.org/json1.html#the_json_valid_function
     * @author inilim
     * @ext PDO pdo_sqlite
     * @return \Closure(string $json, int $flags = 1): bool
     */
    static function jsonValidateViaSqlite(): \Closure
    {
        $closure = _Exp::__asClosure('jsonValidateViaSqlite');
        /** @var \Closure(string $json, int $flags = 1): bool $closure */
        return $closure;
    }

    /**
     * @author inilim
     * INFO win. если json строка занимает 5mb, то парсинг json через sqlite будет стоить 12-15mb суммарно.
     * INFO win. в php84 отслеживание ОЗУ что потребляет sqlite php более не отслеживает!
     * Значительно экономит ОЗУ, но медленее чем json_decode()
     * @ext PDO pdo_sqlite
     * @template B of mixed
     * @return \Closure(string $json, callable $callback, null|positive-int $limit = null, B $valueBreak = false, ('object'|'array'|'int'|'string'|'float'|'bool'|'null')[] $types = []): bool
     */
    static function jsonWalkRecursiveViaSqlite(): \Closure
    {
        $closure = _Exp::__asClosure('jsonWalkRecursiveViaSqlite');
        /** @var \Closure(string $json, callable $callback, null|positive-int $limit = null, B $valueBreak = false, ('object'|'array'|'int'|'string'|'float'|'bool'|'null')[] $types = []): bool $closure */
        return $closure;
    }

    /**
     * @todo tests
     * @author youkidearitai <https://github.com/youkidearitai>
     * Implementation levenshtein distance algorithm.
     * 
     * @ext mbstring
     * @return \Closure(string $str1, string $str2): int
     */
    static function mbLevenshtein(): \Closure
    {
        $closure = _Exp::__asClosure('mbLevenshtein');
        /** @var \Closure(string $str1, string $str2): int $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @todo tests
     * @psalm-import-type Param_1_normalizeHeaders from \TypeExp
     * @psalm-import-type Return_normalizeHeaders from \TypeExp
     * @return \Closure(Param_1_normalizeHeaders $headers): array
     */
    static function normalizeHeaders(): \Closure
    {
        $closure = _Exp::__asClosure('normalizeHeaders');
        /** @var \Closure(Param_1_normalizeHeaders $headers): array $closure */
        return $closure;
    }

    /**
     * @author inilim
     * Создает временный файл sqlite в котором содержится json из файла $pathToFile, для последующи�
     * вызовов связанны�
     * функций
     * Значительно экономит ОЗУ, но медленее чем json_decode()
     * @todo tests
     * @ext PDO pdo_sqlite
     * @throws \InvalidArgumentException
     * @return \Closure(resource|string $source): ?object
     */
    static function openJsonViaSqlite(): \Closure
    {
        $closure = _Exp::__asClosure('openJsonViaSqlite');
        /** @var \Closure(resource|string $source): ?object $closure */
        return $closure;
    }

    /**
     * @author guzzle/guzzle
     * Parses the given proxy URL to make it compatible with the format PHP's stream context expects.
     * @return \Closure(string $url): array
     */
    static function parseProxy(): \Closure
    {
        $closure = _Exp::__asClosure('parseProxy');
        /** @var \Closure(string $url): array $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @return \Closure(array $array, string $needle, bool $ignoreCase = false): bool
     */
    static function stringContainsInArray(): \Closure
    {
        $closure = _Exp::__asClosure('stringContainsInArray');
        /** @var \Closure(array $array, string $needle, bool $ignoreCase = false): bool $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @return \Closure(array $array, string $needle, bool $ignoreCase = false): bool
     */
    static function stringEndsWithInArray(): \Closure
    {
        $closure = _Exp::__asClosure('stringEndsWithInArray');
        /** @var \Closure(array $array, string $needle, bool $ignoreCase = false): bool $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @return \Closure(array $array, string $needle, bool $ignoreCase = false): bool
     */
    static function stringStartsWithInArray(): \Closure
    {
        $closure = _Exp::__asClosure('stringStartsWithInArray');
        /** @var \Closure(array $array, string $needle, bool $ignoreCase = false): bool $closure */
        return $closure;
    }

    /**
     * @author https://token-calculator.net/token-calculator
     * @see https://huggingface.co/microsoft/Phi-3-small-8k-instruct/blob/main/cl100k_base.tiktoken
     * @psalm-import-type Return_tokenCalculator from \TypeExp
     * INFO скорость чуть ниже m2, но не требует RAM
     * INFO есть погрешность с скриптом на сайте
     * 
     * 
     * BPE cl100k_base
     * @return \Closure(): \Closure
     */
    static function tokenCalcCL100KBase(): \Closure
    {
        $closure = _Exp::__asClosure('tokenCalcCL100KBase');
        /** @var \Closure(): \Closure $closure */
        return $closure;
    }

    /**
     * Binary vector to array
     * @return \Closure(string $vector): array
     */
    static function vec_binVecToArray(): \Closure
    {
        $closure = _Exp::__asClosure('vec_binVecToArray');
        /** @var \Closure(string $vector): array $closure */
        return $closure;
    }

    /**
     * Cosine similarity on array vectors.
     * @return \Closure(float[] $vectorA, array $vectorB): float
     */
    static function vec_cosineSimilarity(): \Closure
    {
        $closure = _Exp::__asClosure('vec_cosineSimilarity');
        /** @var \Closure(float[] $vectorA, array $vectorB): float $closure */
        return $closure;
    }

    /**
     * Cosine similarity on binary vectors.
     * @return \Closure(string $binVectorA, string $binVectorB): float
     */
    static function vec_cosineSimilarityBin(): \Closure
    {
        $closure = _Exp::__asClosure('vec_cosineSimilarityBin');
        /** @var \Closure(string $binVectorA, string $binVectorB): float $closure */
        return $closure;
    }

    /**
     * @return \Closure(float[] $vectorA, array $vectorB): float
     */
    static function vec_dotProduct(): \Closure
    {
        $closure = _Exp::__asClosure('vec_dotProduct');
        /** @var \Closure(float[] $vectorA, array $vectorB): float $closure */
        return $closure;
    }

    /**
     * Normalized vector to binary.
     * @return \Closure(array $vector): string
     */
    static function vec_normalVecToBin(): \Closure
    {
        $closure = _Exp::__asClosure('vec_normalVecToBin');
        /** @var \Closure(array $vector): string $closure */
        return $closure;
    }

    /**
     * Normalize a vector.
     * @return \Closure(float[] $vector): array
     */
    static function vec_normalize(): \Closure
    {
        $closure = _Exp::__asClosure('vec_normalize');
        /** @var \Closure(float[] $vector): array $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @todo tests
     * 
     * commands "get:file" "get:count" "get:resource" "end"|"close"|"finish"
     * @return \Closure(?string $dir = null): ?\Closure
     */
    static function writeContentToNewFile(): \Closure
    {
        $closure = _Exp::__asClosure('writeContentToNewFile');
        /** @var \Closure(?string $dir = null): ?\Closure $closure */
        return $closure;
    }

}