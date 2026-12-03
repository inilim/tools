<?php

namespace Inilim\Tool\Closure;

use Inilim\Tool\Time as _Time;

/**
 * Generated typed closure accessors for \Inilim\Tool\Time.
 */
final class Time
{
    /**
     * @link https://php.net/manual/en/function.date.php
     * @return \Closure(string $format, ?int $timestamp = null): ?string
     */
    static function date(): \Closure
    {
        $closure = _Time::__asClosure('date');
        /** @var \Closure(string $format, ?int $timestamp = null): ?string $closure */
        return $closure;
    }

    /**
     * Format a local time/date
     * analog date('pattern');
     * @link https://php.net/manual/en/function.date.php
     * @todo tests
     * @return \Closure(string $format, ?int $timestampMs = null)
     */
    static function dateMs(): \Closure
    {
        $closure = _Time::__asClosure('dateMs');
        /** @var \Closure(string $format, ?int $timestampMs = null) $closure */
        return $closure;
    }

    /**
     * @return \Closure(int $days): int
     */
    static function daysMs(): \Closure
    {
        $closure = _Time::__asClosure('daysMs');
        /** @var \Closure(int $days): int $closure */
        return $closure;
    }

    /**
     * @return \Closure(int $days): int
     */
    static function daysSec(): \Closure
    {
        $closure = _Time::__asClosure('daysSec');
        /** @var \Closure(int $days): int $closure */
        return $closure;
    }

    /**
     * @return \Closure(int $hours): int
     */
    static function hoursToMs(): \Closure
    {
        $closure = _Time::__asClosure('hoursToMs');
        /** @var \Closure(int $hours): int $closure */
        return $closure;
    }

    /**
     * @return \Closure(int $hours): int
     */
    static function hoursToSec(): \Closure
    {
        $closure = _Time::__asClosure('hoursToSec');
        /** @var \Closure(int $hours): int $closure */
        return $closure;
    }

    /**
     * @todo tests
     * @return \Closure($ttl, int $default = 3600): int
     */
    static function lifeTime(): \Closure
    {
        $closure = _Time::__asClosure('lifeTime');
        /** @var \Closure($ttl, int $default = 3600): int $closure */
        return $closure;
    }

    /**
     * @return \Closure(int $min): int
     */
    static function minToMs(): \Closure
    {
        $closure = _Time::__asClosure('minToMs');
        /** @var \Closure(int $min): int $closure */
        return $closure;
    }

    /**
     * @deprecated use Time::minToMs()
     * @return \Closure(int $min): int
     */
    static function minutesToMs(): \Closure
    {
        $closure = _Time::__asClosure('minutesToMs');
        /** @var \Closure(int $min): int $closure */
        return $closure;
    }

    /**
     * @return \Closure(int $min): int
     */
    static function minutesToSec(): \Closure
    {
        $closure = _Time::__asClosure('minutesToSec');
        /** @var \Closure(int $min): int $closure */
        return $closure;
    }

    /**
     * 1 month 30 days
     * @return \Closure(int $months): int
     */
    static function monthsMs(): \Closure
    {
        $closure = _Time::__asClosure('monthsMs');
        /** @var \Closure(int $months): int $closure */
        return $closure;
    }

    /**
     * 1 month 30 days
     * @return \Closure(int $months): int
     */
    static function monthsSec(): \Closure
    {
        $closure = _Time::__asClosure('monthsSec');
        /** @var \Closure(int $months): int $closure */
        return $closure;
    }

    /**
     * @return \Closure(int $ms, ?\DateTimeZone $timezone = null): \DateTime
     */
    static function msToDt(): \Closure
    {
        $closure = _Time::__asClosure('msToDt');
        /** @var \Closure(int $ms, ?\DateTimeZone $timezone = null): \DateTime $closure */
        return $closure;
    }

    /**
     * @return \Closure(int $ms, ?\DateTimeZone $timezone = null): \DateTimeImmutable
     */
    static function msToDtImMut(): \Closure
    {
        $closure = _Time::__asClosure('msToDtImMut');
        /** @var \Closure(int $ms, ?\DateTimeZone $timezone = null): \DateTimeImmutable $closure */
        return $closure;
    }

    /**
     * @return \Closure(int $ms): int
     */
    static function msToSec(): \Closure
    {
        $closure = _Time::__asClosure('msToSec');
        /** @var \Closure(int $ms): int $closure */
        return $closure;
    }

    /**
     * @return \Closure(int $sec, ?\DateTimeZone $timezone = null): \DateTime
     */
    static function secToDt(): \Closure
    {
        $closure = _Time::__asClosure('secToDt');
        /** @var \Closure(int $sec, ?\DateTimeZone $timezone = null): \DateTime $closure */
        return $closure;
    }

    /**
     * @return \Closure(int $sec, ?\DateTimeZone $timezone = null): \DateTimeImmutable
     */
    static function secToDtImMut(): \Closure
    {
        $closure = _Time::__asClosure('secToDtImMut');
        /** @var \Closure(int $sec, ?\DateTimeZone $timezone = null): \DateTimeImmutable $closure */
        return $closure;
    }

    /**
     * @return \Closure(int $seconds): int
     */
    static function secToMs(): \Closure
    {
        $closure = _Time::__asClosure('secToMs');
        /** @var \Closure(int $seconds): int $closure */
        return $closure;
    }

    /**
     * @deprecated use Time::secToMs()
     * @return \Closure(int $sec): int
     */
    static function secondsToMs(): \Closure
    {
        $closure = _Time::__asClosure('secondsToMs');
        /** @var \Closure(int $sec): int $closure */
        return $closure;
    }

    /**
     * @deprecated use Time::sleepMs()
     * @return \Closure(int $v): int
     */
    static function sleepMilSecs(): \Closure
    {
        $closure = _Time::__asClosure('sleepMilSecs');
        /** @var \Closure(int $v): int $closure */
        return $closure;
    }

    /**
     * @return \Closure(int $v): int
     */
    static function sleepMs(): \Closure
    {
        $closure = _Time::__asClosure('sleepMs');
        /** @var \Closure(int $v): int $closure */
        return $closure;
    }

    /**
     * @return \Closure(int $min, int $max): int
     */
    static function sleepRndMilSecs(): \Closure
    {
        $closure = _Time::__asClosure('sleepRndMilSecs');
        /** @var \Closure(int $min, int $max): int $closure */
        return $closure;
    }

    /**
     * @return \Closure(int $min, int $max): int
     */
    static function sleepRndSecs(): \Closure
    {
        $closure = _Time::__asClosure('sleepRndSecs');
        /** @var \Closure(int $min, int $max): int $closure */
        return $closure;
    }

    /**
     * @todo tests
     * @return \Closure(): int
     */
    static function unixMs(): \Closure
    {
        $closure = _Time::__asClosure('unixMs');
        /** @var \Closure(): int $closure */
        return $closure;
    }

    /**
     * @todo tests
     * @return \Closure(): int
     */
    static function unixMsFromGlobals(): \Closure
    {
        $closure = _Time::__asClosure('unixMsFromGlobals');
        /** @var \Closure(): int $closure */
        return $closure;
    }

    /**
     * @return \Closure(int $weeks): int
     */
    static function weeksMs(): \Closure
    {
        $closure = _Time::__asClosure('weeksMs');
        /** @var \Closure(int $weeks): int $closure */
        return $closure;
    }

    /**
     * @return \Closure(int $weeks): int
     */
    static function weeksSec(): \Closure
    {
        $closure = _Time::__asClosure('weeksSec');
        /** @var \Closure(int $weeks): int $closure */
        return $closure;
    }

}