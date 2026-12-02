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

/**
 * Quiz attempt controller for qtype_netlab.
 * Mounts NetLabWorkspace and writes serialized topology + deterministic grade results to the Moodle input.
 *
 * @module     qtype_netlab/attempt
 * @copyright  2026 Boban Blagojevic
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {NetLabWorkspace} from 'filter_netlab/ui/workspace';
import {gradeTopology} from 'filter_netlab/grader';
import {load as loadWorkspaceStrings} from 'filter_netlab/langload';

/**
 * Mount the NetLab simulator for a single quiz question attempt.
 *
 * @param {object} config
 */
export async function init(config) {
    const mount = document.getElementById(config.containerId);
    const input = document.getElementById(config.inputId);
    if (!mount || !input) {
        return;
    }

    let tests = [];
    try {
        tests = JSON.parse(config.gradingTests || '[]');
    } catch (e) {
        tests = [];
    }

    // Restore student's saved topology if resuming or reviewing an attempt.
    let topology = null;
    if (input.value) {
        try {
            const saved = JSON.parse(input.value);
            if (saved && saved.topology) {
                topology = saved.topology;
            }
        } catch (e) {
            topology = null;
        }
    }
    if (!topology && config.initialTopology) {
        try {
            topology = JSON.parse(config.initialTopology);
        } catch (e) {
            topology = null;
        }
    }

    const syncAnswer = (currentTopology) => {
        if (config.readOnly) {
            return;
        }
        const grade = gradeTopology(currentTopology, tests);
        input.value = JSON.stringify({
            topology: currentTopology,
            grade,
        });
    };

    await loadWorkspaceStrings();
    const ws = new NetLabWorkspace(mount, {
        topology,
        preset: config.preset || 'troubleshooting_lab',
        readOnly: Boolean(config.readOnly),
        showPresets: false,
        onChange: syncAnswer,
    });

    if (!config.readOnly && !input.value) {
        syncAnswer(ws.getTopologyJSON());
    }
}
