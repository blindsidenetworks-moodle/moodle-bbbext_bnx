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
 * Allows plugins to limit the courses shown in reports that cover more than one activity.
 *
 * Reports still check the capabilities of the viewer for each activity. This hook only adds conditions on top of
 * those checks, for example to keep the report to the organisation the viewer is working in.
 *
 * Callbacks add SQL conditions on {@see self::$coursefield} with {@see self::add_condition()}. A course must meet
 * all of them. A plugin that should not change anything, for example because it is disabled, adds no condition.
 *
 * @package   bbbext_bnx
 * @copyright 2026 onwards, Blindside Networks Inc
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author    Jesus Federico  (jesus [at] blindsidenetworks [dt] com)
 */
#[\core\attribute\label('Allows plugins to limit the courses shown in reports that cover more than one activity.')]
#[\core\attribute\tags('bbbext_bnx')]
final class filter_report_courses {
    /** @var string[] The SQL conditions. */
    private array $conditions = [];

    /** @var array The named parameters of the conditions. */
    private array $params = [];

    /**
     * Create the hook.
     *
     * @param string $coursefield The SQL field that holds the course ID in the report query.
     */
    public function __construct(
        /** @var string The SQL field that holds the course ID in the report query. */
        public readonly string $coursefield,
    ) {
    }

    /**
     * Add a condition that every course in the report must meet.
     *
     * @param string $sql An SQL condition using {@see self::$coursefield}.
     * @param array $params Named parameters. Reports may require names made with
     *     {@see \core_reportbuilder\local\helpers\database::generate_param_name()}.
     */
    public function add_condition(string $sql, array $params = []): void {
        $this->conditions[] = "({$sql})";
        $this->params = array_merge($this->params, $params);
    }

    /**
     * Return all the conditions together.
     *
     * @return array SQL condition and parameters; '1=1' when no plugin added a condition.
     */
    public function get_sql(): array {
        if (!$this->conditions) {
            return ['1=1', []];
        }
        return [implode(' AND ', $this->conditions), $this->params];
    }
}
