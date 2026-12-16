<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace bbbext_bnx\hook;

/**
 * Tests for the hook that limits the courses shown in reports.
 *
 * @package   bbbext_bnx
 * @copyright 2026 onwards, Blindside Networks Inc
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author    Jesus Federico  (jesus [at] blindsidenetworks [dt] com)
 */
#[\PHPUnit\Framework\Attributes\CoversClass(filter_report_courses::class)]
final class filter_report_courses_test extends \basic_testcase {
    /**
     * Without conditions every course is allowed.
     */
    public function test_no_conditions(): void {
        $hook = new filter_report_courses('r.course');
        $this->assertSame('r.course', $hook->coursefield);
        $this->assertSame(['1=1', []], $hook->get_sql());
    }

    /**
     * A course must meet every condition.
     */
    public function test_conditions_are_combined(): void {
        $hook = new filter_report_courses('r.course');
        $hook->add_condition('r.course > :a', ['a' => 1]);
        $hook->add_condition('r.course < :b OR r.course = :c', ['b' => 5, 'c' => 9]);
        $this->assertSame(
            ['(r.course > :a) AND (r.course < :b OR r.course = :c)', ['a' => 1, 'b' => 5, 'c' => 9]],
            $hook->get_sql()
        );
    }
}
