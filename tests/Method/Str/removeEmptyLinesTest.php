<?php

declare(strict_types=1);

namespace Inilim\Tool\Test\Str;

use Inilim\Tool\Str;
use PHPUnit\Framework\TestCase;

final class removeEmptyLinesTest extends TestCase
{
    // ═══════════════════════════════════════════
    //  BASIC / EDGE CASES
    // ═══════════════════════════════════════════

    public function testEmptyString(): void
    {
        $this->assertSame('', Str::removeEmptyLines(''));
    }

    public function testSingleNonEmptyLineNoNewline(): void
    {
        $this->assertSame('hello', Str::removeEmptyLines('hello'));
    }

    public function testSingleNonEmptyLineWithTrailingNewline(): void
    {
        $this->assertSame("hello\n", Str::removeEmptyLines("hello\n"));
    }

    public function testStringWithNoEmptyLines(): void
    {
        $input = "line1\nline2\nline3";
        $this->assertSame($input, Str::removeEmptyLines($input));
    }

    public function testStringWithNoEmptyLinesAndTrailingNewline(): void
    {
        $input = "line1\nline2\nline3\n";
        $this->assertSame($input, Str::removeEmptyLines($input));
    }

    // ═══════════════════════════════════════════
    //  SIMPLE EMPTY LINES (LF)
    // ═══════════════════════════════════════════

    public function testRemoveSingleEmptyLineBetweenContent(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n\nb"));
    }

    public function testRemoveMultipleConsecutiveEmptyLines(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n\n\n\n\nb"));
    }

    public function testEmptyLinesAtStart(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("\n\na\nb"));
    }

    public function testEmptyLinesAtEnd(): void
    {
        $this->assertSame("a\nb\n", Str::removeEmptyLines("a\nb\n\n"));
    }

    public function testEmptyLinesAtStartAndEnd(): void
    {
        $this->assertSame("a\nb\n", Str::removeEmptyLines("\n\na\nb\n\n"));
    }

    public function testOnlyEmptyLines(): void
    {
        $this->assertSame('', Str::removeEmptyLines("\n\n\n"));
    }

    public function testOnlySingleNewline(): void
    {
        $this->assertSame('', Str::removeEmptyLines("\n"));
    }

    public function testTwoNewlines(): void
    {
        $this->assertSame('', Str::removeEmptyLines("\n\n"));
    }

    public function testManyConsecutiveEmptyLines(): void
    {
        $input = 'start' . \str_repeat("\n", 50) . 'end';
        $this->assertSame("start\nend", Str::removeEmptyLines($input));
    }

    // ═══════════════════════════════════════════
    //  WHITESPACE-ONLY LINES (SPACES)
    // ═══════════════════════════════════════════

    public function testLineWithOnlySingleSpace(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n \nb"));
    }

    public function testLineWithOnlyMultipleSpaces(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n     \nb"));
    }

    public function testLineWithOnlySpacesAtStart(): void
    {
        $this->assertSame('a', Str::removeEmptyLines("   \na"));
    }

    public function testLineWithOnlySpacesAtEnd(): void
    {
        $this->assertSame("a\n", Str::removeEmptyLines("a\n   "));
    }

    public function testOnlySpacesNoNewline(): void
    {
        $this->assertSame('', Str::removeEmptyLines('     '));
    }

    // ═══════════════════════════════════════════
    //  WHITESPACE-ONLY LINES (TABS)
    // ═══════════════════════════════════════════

    public function testLineWithOnlyTab(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n\t\nb"));
    }

    public function testLineWithOnlyMultipleTabs(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n\t\t\t\nb"));
    }

    public function testOnlyTabsNoNewline(): void
    {
        $this->assertSame('', Str::removeEmptyLines("\t\t\t"));
    }

    public function testLineWithOnlyTabsAtStart(): void
    {
        $this->assertSame('content', Str::removeEmptyLines("\t\t\ncontent"));
    }

    public function testLineWithOnlyTabsAtEnd(): void
    {
        $this->assertSame("content\n", Str::removeEmptyLines("content\n\t\t"));
    }

    // ═══════════════════════════════════════════
    //  MIXED SPACES AND TABS
    // ═══════════════════════════════════════════

    public function testLineWithMixedSpacesAndTabs(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n \t \t \nb"));
    }

    public function testMultipleWhitespaceOnlyLines(): void
    {
        $input = "a\n  \n\t\t\n \t \nb";
        $this->assertSame("a\nb", Str::removeEmptyLines($input));
    }

    public function testMixedWhitespaceAndEmptyLines(): void
    {
        $input = "a\n\n  \n\n\t\n\nb";
        $this->assertSame("a\nb", Str::removeEmptyLines($input));
    }

    // ═══════════════════════════════════════════
    //  INVISIBLE UNICODE CHARACTERS
    // ═══════════════════════════════════════════

    public function testLineWithOnlyNbsp(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n\u{00A0}\nb"));
    }

    public function testLineWithOnlyZeroWidthSpace(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n\u{200B}\nb"));
    }

    public function testLineWithOnlyZeroWidthNonJoiner(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n\u{200C}\nb"));
    }

    public function testLineWithOnlyZeroWidthJoiner(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n\u{200D}\nb"));
    }

    public function testLineWithOnlySoftHyphen(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n\u{00AD}\nb"));
    }

    public function testLineWithOnlyBom(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n\u{FEFF}\nb"));
    }

    public function testLineWithOnlyWordJoiner(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n\u{2060}\nb"));
    }

    public function testLineWithOnlyEmSpace(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n\u{2003}\nb"));
    }

    public function testLineWithOnlyEnSpace(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n\u{2002}\nb"));
    }

    public function testLineWithOnlyIdeographicSpace(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n\u{3000}\nb"));
    }

    public function testLineWithOnlyArabicLetterMark(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n\u{061C}\nb"));
    }

    public function testLineWithOnlyCombiningGraphemeJoiner(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n\u{034F}\nb"));
    }

    public function testLineWithOnlyHangulChoseongFiller(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n\u{115F}\nb"));
    }

    public function testLineWithOnlyHangulJungseongFiller(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n\u{1160}\nb"));
    }

    public function testLineWithOnlyBraillePatternBlank(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n\u{2800}\nb"));
    }

    public function testLineWithOnlyLeftToRightMark(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n\u{200E}\nb"));
    }

    public function testLineWithOnlyRightToLeftMark(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n\u{200F}\nb"));
    }

    public function testLineWithOnlyThinSpace(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n\u{2009}\nb"));
    }

    public function testLineWithOnlyHairSpace(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n\u{200A}\nb"));
    }

    public function testLineWithOnlyNarrowNoBreakSpace(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n\u{202F}\nb"));
    }

    public function testLineWithOnlyMediumMathematicalSpace(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n\u{205F}\nb"));
    }

    public function testLineWithOnlyMongolianVowelSeparator(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n\u{180E}\nb"));
    }

    public function testLineWithOnlyHangulLetterFiller(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n\u{3164}\nb"));
    }

    public function testLineWithOnlyHalfwidthHangulFiller(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n\u{FFA0}\nb"));
    }

    public function testLineWithOnlyFigureSpace(): void
    {
        // U+2007 FIGURE SPACE
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n\u{2007}\nb"));
    }

    public function testLineWithOnlyPunctuationSpace(): void
    {
        // U+2008 PUNCTUATION SPACE
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n\u{2008}\nb"));
    }

    // ═══════════════════════════════════════════
    //  MIXED INVISIBLE CHARACTERS
    // ═══════════════════════════════════════════

    public function testLineWithMixedInvisibleCharacters(): void
    {
        $invisible = "\u{200B}\u{200C}\u{00A0}\u{FEFF}";
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n{$invisible}\nb"));
    }

    public function testLineWithSpacesTabsAndInvisible(): void
    {
        $invisible = " \t\u{00A0}\u{200B}\u{FEFF}\u{200D}\u{200C}";
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n{$invisible}\nb"));
    }

    public function testMultipleInvisibleOnlyLines(): void
    {
        $input = "a\n\u{200B}\n\u{FEFF}\n\u{00A0}\nb";
        $this->assertSame("a\nb", Str::removeEmptyLines($input));
    }

    public function testOnlyInvisibleCharactersNoNewline(): void
    {
        $this->assertSame('', Str::removeEmptyLines("\u{200B}\u{200C}\u{FEFF}\u{00A0}"));
    }

    // ═══════════════════════════════════════════
    //  PRESERVE NON-EMPTY LINES WITH WHITESPACE
    // ═══════════════════════════════════════════

    public function testPreserveLineWithLeadingSpaces(): void
    {
        $input    = "  line1\n\n  line2";
        $expected = "  line1\n  line2";
        $this->assertSame($expected, Str::removeEmptyLines($input));
    }

    public function testPreserveLineWithTrailingSpaces(): void
    {
        $input    = "line1  \n\nline2  ";
        $expected = "line1  \nline2  ";
        $this->assertSame($expected, Str::removeEmptyLines($input));
    }

    public function testPreserveLineWithLeadingAndTrailingSpaces(): void
    {
        $input    = "  line1  \n\n  line2  ";
        $expected = "  line1  \n  line2  ";
        $this->assertSame($expected, Str::removeEmptyLines($input));
    }

    public function testPreserveLineWithVisibleAndInvisibleCharacters(): void
    {
        $input = "a\u{200B}\nb";
        $this->assertSame($input, Str::removeEmptyLines($input));
    }

    public function testPreserveLineWithVisibleAndTrailingInvisible(): void
    {
        $input = "text\u{200B}\u{FEFF}\nline2";
        $this->assertSame($input, Str::removeEmptyLines($input));
    }

    public function testPreserveLineWithVisibleBetweenInvisible(): void
    {
        $input = "\u{200B}x\u{200B}\nline2";
        $this->assertSame($input, Str::removeEmptyLines($input));
    }

    public function testPreserveLineWithLeadingVisibleTrailingInvisible(): void
    {
        $input = "x\u{200B}\u{FEFF}\na";
        $this->assertSame($input, Str::removeEmptyLines($input));
    }

    // ═══════════════════════════════════════════
    //  DIFFERENT LINE ENDINGS: CRLF
    // ═══════════════════════════════════════════

    public function testCrLfRemoveEmptyLines(): void
    {
        $this->assertSame("a\r\nb", Str::removeEmptyLines("a\r\n\r\nb"));
    }

    public function testCrLfMultipleEmptyLines(): void
    {
        $this->assertSame("a\r\nb", Str::removeEmptyLines("a\r\n\r\n\r\n\r\nb"));
    }

    public function testCrLfEmptyLinesAtStart(): void
    {
        $this->assertSame('a', Str::removeEmptyLines("\r\n\r\na"));
    }

    public function testCrLfEmptyLinesAtEnd(): void
    {
        $this->assertSame("a\r\n", Str::removeEmptyLines("a\r\n\r\n"));
    }

    public function testCrLfWhitespaceOnlyLine(): void
    {
        $this->assertSame("a\r\nb", Str::removeEmptyLines("a\r\n   \r\nb"));
    }

    public function testCrLfTabOnlyLine(): void
    {
        $this->assertSame("a\r\nb", Str::removeEmptyLines("a\r\n\t\r\nb"));
    }

    public function testCrLfNoEmptyLines(): void
    {
        $input = "a\r\nb\r\nc";
        $this->assertSame($input, Str::removeEmptyLines($input));
    }

    public function testCrLfTrailingNewlinePreserved(): void
    {
        $input = "a\r\nb\r\n";
        $this->assertSame($input, Str::removeEmptyLines($input));
    }

    public function testCrLfInvisibleOnlyLine(): void
    {
        $this->assertSame("a\r\nb", Str::removeEmptyLines("a\r\n\u{200B}\r\nb"));
    }

    // ═══════════════════════════════════════════
    //  DIFFERENT LINE ENDINGS: CR
    // ═══════════════════════════════════════════

    public function testCrRemoveEmptyLines(): void
    {
        $this->assertSame("a\rb", Str::removeEmptyLines("a\r\rb"));
    }

    public function testCrMultipleEmptyLines(): void
    {
        $this->assertSame("a\rb", Str::removeEmptyLines("a\r\r\r\rb"));
    }

    public function testCrWhitespaceOnlyLine(): void
    {
        $this->assertSame("a\rb", Str::removeEmptyLines("a\r   \rb"));
    }

    public function testCrNoEmptyLines(): void
    {
        $input = "a\rb\rc";
        $this->assertSame($input, Str::removeEmptyLines($input));
    }

    // ═══════════════════════════════════════════
    //  MIXED LINE ENDINGS
    // ═══════════════════════════════════════════

    public function testMixedLineEndingsPreservedWhenNonEmpty(): void
    {
        $input = "a\nb\r\nc\rd";
        $this->assertSame($input, Str::removeEmptyLines($input));
    }

    public function testMixedLineEndingsWithEmptyLines(): void
    {
        $input    = "a\n\nb\r\n\r\nc\r\rd";
        $expected = "a\nb\r\nc\rd";
        $this->assertSame($expected, Str::removeEmptyLines($input));
    }

    public function testMixedLineEndingsWithWhitespaceLines(): void
    {
        $input    = "a\n   \nb\r\n\t\rc";
        $expected = "a\nb\r\nc";
        $this->assertSame($expected, Str::removeEmptyLines($input));
    }

    // ═══════════════════════════════════════════
    //  UNICODE CONTENT PRESERVATION
    // ═══════════════════════════════════════════

    public function testPreserveCyrillicContent(): void
    {
        $input    = "Привет\n\nМир";
        $expected = "Привет\nМир";
        $this->assertSame($expected, Str::removeEmptyLines($input));
    }

    public function testPreserveCjkContent(): void
    {
        $input    = "你好\n\n世界";
        $expected = "你好\n世界";
        $this->assertSame($expected, Str::removeEmptyLines($input));
    }

    public function testPreserveEmojiContent(): void
    {
        $input    = "🎉\n\n🎊\n\n🎈";
        $expected = "🎉\n🎊\n🎈";
        $this->assertSame($expected, Str::removeEmptyLines($input));
    }

    public function testPreserveMixedUnicodeContent(): void
    {
        $input    = "café\n\nnaïve\n\n日本語\n\n🚀";
        $expected = "café\nnaïve\n日本語\n🚀";
        $this->assertSame($expected, Str::removeEmptyLines($input));
    }

    public function testPreserveAccentedCharacters(): void
    {
        $input    = "über\n\nrésumé\n\npiñata";
        $expected = "über\nrésumé\npiñata";
        $this->assertSame($expected, Str::removeEmptyLines($input));
    }

    // ═══════════════════════════════════════════
    //  COMPLEX / REALISTIC SCENARIOS
    // ═══════════════════════════════════════════

    public function testComplexMultilineString(): void
    {
        $input    = "header\n\n  \n\t\ncontent\n\n\n  footer  \n   ";
        $expected = "header\ncontent\n  footer  \n";
        $this->assertSame($expected, Str::removeEmptyLines($input));
    }

    public function testRealisticCodeBlock(): void
    {
        $input = "<?php\n\nnamespace App;\n\n\nclass Foo\n{\n    \n    public function bar()\n    {\n    }\n\n    \n}\n";
        $expected = "<?php\nnamespace App;\nclass Foo\n{\n    public function bar()\n    {\n    }\n}\n";
        $this->assertSame($expected, Str::removeEmptyLines($input));
    }

    public function testRealisticConfigFile(): void
    {
        $input = "[database]\nhost=localhost\n\n\nport=3306\n  \n[cache]\n\ndriver=redis\n";
        $expected = "[database]\nhost=localhost\nport=3306\n[cache]\ndriver=redis\n";
        $this->assertSame($expected, Str::removeEmptyLines($input));
    }

    public function testCsvWithEmptyRows(): void
    {
        $input    = "a,b,c\n1,2,3\n\n4,5,6\n   \n7,8,9\n";
        $expected = "a,b,c\n1,2,3\n4,5,6\n7,8,9\n";
        $this->assertSame($expected, Str::removeEmptyLines($input));
    }

    public function testMarkdownWithEmptyLines(): void
    {
        $input = "# Title\n\nSome paragraph.\n\n\nAnother paragraph.\n  \n## Section\n\nContent.\n";
        $expected = "# Title\nSome paragraph.\nAnother paragraph.\n## Section\nContent.\n";
        $this->assertSame($expected, Str::removeEmptyLines($input));
    }

    public function testAllLinesHaveLeadingWhitespace(): void
    {
        $input    = "  line1  \n\n\tline2\t\n   \nline3";
        $expected = "  line1  \n\tline2\t\nline3";
        $this->assertSame($expected, Str::removeEmptyLines($input));
    }

    public function testEmptyLinesWithVariousWhitespace(): void
    {
        $input    = "a\n \n  \n   \n\t\n\t\t\n \t \nb";
        $expected = "a\nb";
        $this->assertSame($expected, Str::removeEmptyLines($input));
    }

    public function testTrailingNewlinePreservedWhenLastLineNonEmpty(): void
    {
        $this->assertSame("a\nb\n", Str::removeEmptyLines("a\nb\n"));
    }

    // ═══════════════════════════════════════════
    //  TRAILING / LEADING NEWLINE EDGE CASES
    // ═══════════════════════════════════════════

    public function testTrailingEmptyLineRemovedNewlinePreserved(): void
    {
        $this->assertSame("a\nb\n", Str::removeEmptyLines("a\nb\n\n"));
    }

    public function testLeadingNewlineRemoved(): void
    {
        $this->assertSame('a', Str::removeEmptyLines("\na"));
    }

    public function testMultipleLeadingNewlinesRemoved(): void
    {
        $this->assertSame('a', Str::removeEmptyLines("\n\n\na"));
    }

    public function testLeadingWhitespaceLinesRemoved(): void
    {
        $this->assertSame('a', Str::removeEmptyLines("  \n\t\n\u{200B}\na"));
    }

    public function testSingleLineWithTrailingNewlinePreserved(): void
    {
        $this->assertSame("only\n", Str::removeEmptyLines("only\n"));
    }

    public function testSingleLineNoTrailingNewline(): void
    {
        $this->assertSame('only', Str::removeEmptyLines('only'));
    }

    // ═══════════════════════════════════════════
    //  SINGLE CHARACTER LINES
    // ═══════════════════════════════════════════

    public function testPreserveSingleCharacterLines(): void
    {
        $input    = "a\n\nb\n\nc\n\nd";
        $expected = "a\nb\nc\nd";
        $this->assertSame($expected, Str::removeEmptyLines($input));
    }

    public function testPreserveSingleSpaceLineAsEmpty(): void
    {
        $this->assertSame("a\nb", Str::removeEmptyLines("a\n \nb"));
    }

    public function testPreserveSingleVisibleCharWithInvisiblePadding(): void
    {
        $input = "\u{200B}\u{200C}x\u{200D}\u{FEFF}\na";
        $this->assertSame($input, Str::removeEmptyLines($input));
    }

    // ═══════════════════════════════════════════
    //  NON-UTF-8 FALLBACK
    // ═══════════════════════════════════════════

    public function testNonUtf8StringWindows1251(): void
    {
        // "Привет\r\n\r\nМир" in Windows-1251
        $input    = "\xCF\xF0\xE8\xE2\xE5\xF2\r\n\r\n\xCC\xE8\xF0";
        $expected = "\xCF\xF0\xE8\xE2\xE5\xF2\r\n\xCC\xE8\xF0";
        $this->assertSame($expected, Str::removeEmptyLines($input));
    }

    public function testNonUtf8StringLatin1(): void
    {
        // "café\n\nrésumé" in Latin-1 (ISO-8859-1)
        $input    = "caf\xE9\n\nr\xE9sum\xE9";
        $expected = "caf\xE9\nr\xE9sum\xE9";
        $this->assertSame($expected, Str::removeEmptyLines($input));
    }

    public function testNonUtf8WithWhitespaceLines(): void
    {
        // Latin-1 string with whitespace-only lines
        $input    = "caf\xE9\n   \n\t\nr\xE9sum\xE9";
        $expected = "caf\xE9\nr\xE9sum\xE9";
        $this->assertSame($expected, Str::removeEmptyLines($input));
    }

    public function testNonUtf8TrailingBlankLine(): void
    {
        // Latin-1: "text\n   " (trailing spaces, no newline)
        $input    = "caf\xE9\n   ";
        $expected = "caf\xE9\n";
        $this->assertSame($expected, Str::removeEmptyLines($input));
    }

    public function testNonUtf8OnlyWhitespace(): void
    {
        $this->assertSame('', Str::removeEmptyLines("   \t\t  "));
    }

    // ═══════════════════════════════════════════
    //  DATA PROVIDER: COMPREHENSIVE PAIRED TESTS
    // ═══════════════════════════════════════════

    /**
     * @dataProvider removeEmptyLinesProvider
     */
    public function testRemoveEmptyLinesDataProvider(string $expected, string $input): void
    {
        $this->assertSame($expected, Str::removeEmptyLines($input));
    }

    public function removeEmptyLinesProvider(): array
    {
        return [
            // Basic
            'empty string'                       => ['', ''],
            'single newline'                     => ['', "\n"],
            'double newline'                     => ['', "\n\n"],
            'triple newline'                     => ['', "\n\n\n"],
            'only spaces no newline'             => ['', '     '],
            'only tabs no newline'               => ['', "\t\t\t"],
            'spaces then newline'                => ['', "   \n"],
            'spaces with newlines'               => ['', "  \n  \n  "],
            'tabs with newlines'                 => ['', "\t\n\t\n\t"],

            // No change needed
            'no empty lines lf'                  => ["a\nb\nc", "a\nb\nc"],
            'no empty lines crlf'                => ["a\r\nb\r\nc", "a\r\nb\r\nc"],
            'no empty lines cr'                  => ["a\rb\rc", "a\rb\rc"],
            'single word'                        => ['hello', 'hello'],
            'single word trailing lf'            => ["hello\n", "hello\n"],

            // Simple removal
            'simple remove lf'                   => ["a\nb", "a\n\nb"],
            'simple remove crlf'                 => ["a\r\nb", "a\r\n\r\nb"],
            'simple remove cr'                   => ["a\rb", "a\r\rb"],
            'remove multiple lf'                 => ["a\nb", "a\n\n\n\nb"],
            'remove multiple crlf'               => ["a\r\nb", "a\r\n\r\n\r\n\r\nb"],

            // Leading empty
            'leading empty lf'                   => ['a', "\na"],
            'leading empty crlf'                 => ['a', "\r\na"],
            'leading empty cr'                   => ['a', "\ra"],
            'leading multiple empty'             => ['a', "\n\n\na"],
            'leading whitespace empty'           => ['a', "  \n\t\na"],

            // Trailing empty
            'trailing empty lf'                  => ["a\n", "a\n\n"],
            'trailing empty crlf'                => ["a\r\n", "a\r\n\r\n"],
            'trailing empty cr'                  => ["a\r", "a\r\r"],
            'trailing whitespace empty'          => ["a\n", "a\n  \n\t"],

            // Whitespace-only lines
            'spaces line removed'                => ["a\nb", "a\n   \nb"],
            'tabs line removed'                  => ["a\nb", "a\n\t\t\nb"],
            'mixed ws line removed'              => ["a\nb", "a\n \t \nb"],

            // Unicode content
            'cyrillic preserved'                 => ["Привет\nМир", "Привет\n\nМир"],
            'cjk preserved'                      => ["你好\n世界", "你好\n\n世界"],
            'emoji preserved'                    => ["🎉\n🎊", "🎉\n\n🎊"],
            'accented preserved'                 => ["café\nrésumé", "café\n\nrésumé"],
            'mixed unicode'                      => ["café\n世界\n🚀", "café\n\n世界\n\n🚀"],

            // Invisible characters
            'nbsp line removed'                  => ["a\nb", "a\n\u{00A0}\nb"],
            'zwsp line removed'                  => ["a\nb", "a\n\u{200B}\nb"],
            'bom line removed'                   => ["a\nb", "a\n\u{FEFF}\nb"],
            'soft hyphen line removed'           => ["a\nb", "a\n\u{00AD}\nb"],
            'zwj line removed'                   => ["a\nb", "a\n\u{200D}\nb"],
            'zwnj line removed'                  => ["a\nb", "a\n\u{200C}\nb"],
            'em space line removed'              => ["a\nb", "a\n\u{2003}\nb"],
            'en space line removed'              => ["a\nb", "a\n\u{2002}\nb"],
            'ideographic space line removed'     => ["a\nb", "a\n\u{3000}\nb"],
            'word joiner line removed'           => ["a\nb", "a\n\u{2060}\nb"],
            'braille blank line removed'         => ["a\nb", "a\n\u{2800}\nb"],
            'ltr mark line removed'              => ["a\nb", "a\n\u{200E}\nb"],
            'rtl mark line removed'              => ["a\nb", "a\n\u{200F}\nb"],
            'thin space line removed'            => ["a\nb", "a\n\u{2009}\nb"],
            'hair space line removed'            => ["a\nb", "a\n\u{200A}\nb"],

            // Mixed invisible
            'mixed invisible line removed'       => ["a\nb", "a\n\u{200B}\u{FEFF}\u{00A0}\nb"],
            'space tab invisible removed'        => ["a\nb", "a\n \t\u{200B}\u{FEFF}\nb"],

            // Non-empty lines with invisible chars
            'visible with trailing zwsp'         => ["a\u{200B}\nb", "a\u{200B}\nb"],
            'visible between invisible'          => ["\u{200B}x\u{200B}\na", "\u{200B}x\u{200B}\na"],

            // Complex
            'complex multiline'                  => ["h\nc\nf\n", "h\n\n  \n\t\nc\n\n\nf\n   "],
            'many empty between'                 => ["start\nend", "start" . \str_repeat("\n", 20) . "end"],
            'various ws lines'                   => ["a\nb", "a\n \n  \n   \n\t\n\t\t\n \t \nb"],
        ];
    }

    // ═══════════════════════════════════════════
    //  IDEMPOTENCY
    // ═══════════════════════════════════════════

    public function testIdempotentOnEmptyInput(): void
    {
        $result = Str::removeEmptyLines('');
        $this->assertSame($result, Str::removeEmptyLines($result));
    }

    public function testIdempotentOnCleanInput(): void
    {
        $input  = "a\nb\nc";
        $result = Str::removeEmptyLines($input);
        $this->assertSame($result, Str::removeEmptyLines($result));
    }

    public function testIdempotentAfterRemoval(): void
    {
        $input  = "a\n\n  \n\t\nb\n\nc";
        $result = Str::removeEmptyLines($input);
        $this->assertSame($result, Str::removeEmptyLines($result));
    }

    // ═══════════════════════════════════════════
    //  RETURN TYPE / CONTRACT
    // ═══════════════════════════════════════════

    public function testAlwaysReturnsString(): void
    {
        $this->assertIsString(Str::removeEmptyLines(''));
        $this->assertIsString(Str::removeEmptyLines("\n"));
        $this->assertIsString(Str::removeEmptyLines('hello'));
        $this->assertIsString(Str::removeEmptyLines("a\n\nb"));
    }

    public function testResultNeverContainsBlankLines(): void
    {
        $inputs = [
            "a\n\nb\n\nc",
            "  \n\t\n\u{200B}\ncontent\n\n   \nmore\n",
            "\n\n\n\n\n",
            "a\r\n\r\nb\r\n   \r\nc",
        ];

        foreach ($inputs as $input) {
            $result = Str::removeEmptyLines($input);
            $parts  = \preg_split('/(\r\n|\n|\r)/', $result, -1, \PREG_SPLIT_DELIM_CAPTURE);
            $count  = \count($parts);
            for ($i = 0; $i < $count; $i += 2) {
                $line = $parts[$i];
                $sep  = $parts[$i + 1] ?? null;
                if ($sep !== null) {
                    $this->assertNotSame('', $line, "Found empty line in result: " . \addcslashes($result, "\r\n\t"));
                    $this->assertFalse(
                        (bool) \preg_match('/^[\s\x{00A0}\x{200B}\x{FEFF}\x{00AD}\x{200C}\x{200D}]*$/u', $line),
                        "Found blank line in result: " . \addcslashes($result, "\r\n\t")
                    );
                }
            }
        }
    }
}
