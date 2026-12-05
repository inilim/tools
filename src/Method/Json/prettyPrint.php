<?php

declare(strict_types=1);

namespace Inilim\Tool\Method\Json;

/**
 * @author <http://stackoverflow.com/questions/6054033/pretty-printing-json-with-php>
 * @todo tests
 * @param string $json A JSON formatted object definition
 * @return string The nicely formatted JSON definition
 */
function prettyPrint(string $json): string
{
	$result = '';
	$level = 0;
	$inQuotes = false;
	$inEscape = false;
	$endsLineLevel = NULL;
	$jsonLength = \strlen($json);

	for ($i = 0; $i < $jsonLength; $i++) {
		$char = $json[$i];
		$newLineLevel = NULL;
		$post = "";
		if ($endsLineLevel !== NULL) {
			$newLineLevel = $endsLineLevel;
			$endsLineLevel = NULL;
		}
		if ($inEscape) {
			$inEscape = false;
		} else if ($char === '"') {
			$inQuotes = !$inQuotes;
		} else if (! $inQuotes) {
			switch ($char) {
				case '}':
				case ']':
					$level--;
					$endsLineLevel = NULL;
					$newLineLevel = $level;
					break;

				case '{':
				case '[':
					$level++;
				case ',':
					$endsLineLevel = $level;
					break;

				case ':':
					$post = " ";
					break;

				case " ":
				case "\t":
				case "\n":
				case "\r":
					$char = "";
					$endsLineLevel = $newLineLevel;
					$newLineLevel = NULL;
					break;
			}
		} else if ($char === '\\') {
			$inEscape = true;
		}
		if ($newLineLevel !== NULL) {
			$result .= "\n" . \str_repeat("\t", $newLineLevel);
		}
		$result .= $char . $post;
	}

	return $result;
}
