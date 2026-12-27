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
 * Activity wizard of the qtype_netlab editing form: three steps (starting topology, locked parts, points) over the
 * same fields as the plain form, which stay available underneath.
 *
 * @module     qtype_netlab/activity_wizard-lazy
 * @copyright  2026 Boban Blagojevic
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {getStrings} from 'core/str';
import {NetLabWorkspace} from 'filter_netlab/ui/workspace-lazy';
import {NETLAB_PRESETS} from 'filter_netlab/presets-lazy';
import {load as loadWorkspaceStrings} from 'filter_netlab/langload';

const KEYS = [
    'wiz_title', 'wiz_step1', 'wiz_step2', 'wiz_step3', 'wiz_help1', 'wiz_help2', 'wiz_help3', 'wiz_devices', 'wiz_cables',
    'wiz_none', 'wiz_total', 'wiz_share', 'wiz_load_preset', 'wiz_no_tests',
];

/**
 * A small element.
 *
 * @param {string} tag
 * @param {object} attrs
 * @param {Array<Node|string>} children
 * @returns {HTMLElement}
 */
function el(tag, attrs = {}, children = []) {
    const node = document.createElement(tag);
    Object.entries(attrs).forEach(([k, v]) => {
        if (k === 'className') {
            node.className = v;
        } else {
            node.setAttribute(k, v);
        }
    });
    children.forEach((c) => node.append(c));
    return node;
}

/**
 * Starting topology from the form: the textarea, or else the selected preset.
 *
 * @param {HTMLTextAreaElement} area
 * @param {HTMLSelectElement|null} preset
 * @returns {object|null}
 */
function startTopology(area, preset) {
    try {
        const parsed = area.value.trim() ? JSON.parse(area.value) : null;
        if (parsed && parsed.devices) {
            return parsed;
        }
    } catch (e) {
        // Fall back to the preset below.
    }
    const key = preset ? preset.value : 'troubleshooting_lab';
    return JSON.parse(JSON.stringify((NETLAB_PRESETS[key] || NETLAB_PRESETS.troubleshooting_lab).topology));
}

/**
 * Step 2: a check box per device and cable.
 *
 * @param {HTMLElement} body
 * @param {NetLabWorkspace} ws
 * @param {object} s Strings.
 */
function renderLocks(body, ws, s) {
    body.textContent = '';
    body.append(el('p', {}, [s.wiz_help2]));
    const group = (title, items) => {
        body.append(el('h4', {}, [title]));
        if (!items.length) {
            body.append(el('p', {}, [s.wiz_none]));
            return;
        }
        const list = el('div', {className: 'd-flex flex-wrap'});
        items.forEach(({label, obj}) => {
            const box = el('input', {type: 'checkbox', className: 'mr-1'});
            box.checked = Boolean(obj.locked);
            box.addEventListener('change', () => {
                obj.locked = box.checked;
                ws.canvas.render(ws.sim);
                ws.notifyChange();
            });
            list.append(el('label', {className: 'mr-3'}, [box, label]));
        });
        body.append(list);
    };
    group(s.wiz_devices, Array.from(ws.sim.devices.values()).map((d) => ({label: d.hostname, obj: d})));
    group(s.wiz_cables, Array.from(ws.sim.links.values()).map((l) => ({
        label: `${l.a.deviceId}:${l.a.iface} - ${l.b.deviceId}:${l.b.iface}`, obj: l,
    })));
}

/**
 * Step 3: weight of every grading test and the share of the grade it carries.
 *
 * @param {HTMLElement} body
 * @param {HTMLTextAreaElement} area
 * @param {object} s Strings.
 */
function renderPoints(body, area, s) {
    body.textContent = '';
    body.append(el('p', {}, [s.wiz_help3]));
    let tests = [];
    try {
        tests = JSON.parse(area.value || '[]');
    } catch (e) {
        tests = [];
    }
    if (!Array.isArray(tests) || !tests.length) {
        body.append(el('p', {}, [s.wiz_no_tests]));
        return;
    }
    const table = el('table', {className: 'table table-sm'});
    const total = () => tests.reduce((sum, t) => sum + (Number(t.weight) || 0), 0);
    const shares = [];
    const refresh = () => {
        const sum = total();
        shares.forEach(({cell, test}) => {
            cell.textContent = sum > 0 ? `${Math.round(((Number(test.weight) || 0) / sum) * 100)}%` : '0%';
        });
        foot.textContent = `${s.wiz_total}: ${sum}`;
    };
    const foot = el('p', {className: 'font-weight-bold'});
    tests.forEach((test) => {
        const input = el('input', {
            type: 'number', min: '0', step: '0.5', className: 'form-control form-control-sm', style: 'width:6rem',
        });
        input.value = String(test.weight ?? 1);
        const cell = el('td');
        shares.push({cell, test});
        input.addEventListener('change', () => {
            test.weight = Math.max(0, Number(input.value) || 0);
            area.value = JSON.stringify(tests, null, 2);
            area.dispatchEvent(new Event('change', {bubbles: true}));
            refresh();
        });
        table.append(el('tr', {}, [el('td', {}, [test.label || test.id || test.type]), el('td', {}, [test.type]),
            el('td', {}, [input]), cell]));
    });
    table.prepend(el('tr', {}, [el('th', {}, ['']), el('th', {}, ['']), el('th', {}, [s.wiz_step3]), el('th', {}, [s.wiz_share])]));
    body.append(table, foot);
    refresh();
}

/**
 * Mount the wizard above the starting topology field.
 */
export async function init() {
    const area = document.getElementById('id_initialtopology');
    const preset = document.getElementById('id_preset');
    if (!area || area.dataset.netlabWizard === '1') {
        return;
    }
    area.dataset.netlabWizard = '1';
    const grading = document.getElementById('id_gradingtests');
    const strings = await getStrings(KEYS.map((key) => ({key, component: 'qtype_netlab'})));
    const s = Object.fromEntries(KEYS.map((key, i) => [key, strings[i]]));
    await loadWorkspaceStrings();

    const steps = [s.wiz_step1, s.wiz_step2, s.wiz_step3];
    const tabs = el('div', {className: 'btn-group mb-2', role: 'group'});
    const bodies = steps.map(() => el('div', {className: 'netlab-wizard-body'}));
    const stage = el('div', {className: 'mb-2'}, [el('p', {}, [s.wiz_help1])]);
    const canvas = el('div', {className: 'netlab-wizard-canvas'});
    stage.append(canvas);
    bodies[0].append(stage);
    let ws = null;
    const mount = () => {
        const topology = startTopology(area, preset);
        ws = new NetLabWorkspace(canvas, {
            topology, showPresets: false, authoring: true,
            onChange: (current) => {
                area.value = JSON.stringify(current);
            },
        });
    };
    mount();
    const buttons = steps.map((label, i) => {
        const b = el('button', {type: 'button', className: 'btn btn-secondary'}, [`${i + 1}. ${label}`]);
        b.addEventListener('click', () => {
            bodies.forEach((body, j) => {
                body.style.display = i === j ? '' : 'none';
            });
            buttons.forEach((x, j) => x.classList.toggle('active', i === j));
            if (i === 1) {
                renderLocks(bodies[1], ws, s);
            } else if (i === 2) {
                renderPoints(bodies[2], grading, s);
            }
        });
        tabs.append(b);
        return b;
    });
    const loadBtn = el('button', {type: 'button', className: 'btn btn-link'}, [s.wiz_load_preset]);
    loadBtn.addEventListener('click', () => {
        area.value = '';
        canvas.textContent = '';
        mount();
        ws.notifyChange();
    });
    stage.append(loadBtn);
    const box = el('div', {className: 'netlab-wizard card card-body mb-3'}, [el('h3', {}, [s.wiz_title]), tabs, ...bodies]);
    bodies.slice(1).forEach((b) => {
        b.style.display = 'none';
    });
    buttons[0].classList.add('active');
    const row = area.closest('.fitem, .form-group') || area;
    row.parentNode.insertBefore(box, row);
}
