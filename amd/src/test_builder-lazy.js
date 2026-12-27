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
 * Visual grading assertion builder for qtype_netlab editing form.
 *
 * Renders an interactive row-based builder above the #id_gradingtests textarea
 * and keeps both two-way synchronized so teachers do not have to author raw JSON.
 *
 * @module     qtype_netlab/test_builder-lazy
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/* eslint-disable camelcase, quote-props */
import {getStrings} from 'core/str';
import {gradeTopology} from 'filter_netlab/grader-lazy';
import {NETLAB_PRESETS} from 'filter_netlab/presets-lazy';

const COMPONENT = 'qtype_netlab';

const TEST_SCHEMAS = {
    ping: [
        {key: 'src', placeholder: 'PC1'},
        {key: 'dst', placeholder: '192.168.1.20'},
        {key: 'expectSuccess', kind: 'bool', defaultVal: true},
    ],
    ping6: [
        {key: 'src', placeholder: 'PC1'},
        {key: 'dst', placeholder: '2001:db8:2::10'},
        {key: 'expectSuccess', kind: 'bool', defaultVal: true},
    ],
    traceroute: [
        {key: 'src', placeholder: 'PC1'},
        {key: 'dst', placeholder: '10.0.2.10'},
    ],
    http: [
        {key: 'src', placeholder: 'PC1'},
        {key: 'host', placeholder: '10.0.2.50'},
        {key: 'expectStatus', kind: 'number', defaultVal: 200},
    ],
    dns: [
        {key: 'src', placeholder: 'PC1'},
        {key: 'hostname', placeholder: 'www.example.com'},
        {key: 'expectValue', placeholder: '10.0.2.50'},
    ],
    dhcp: [
        {key: 'client', placeholder: 'PC1'},
        {key: 'expectSubnet', placeholder: '10.0.1.0/24'},
    ],
    interface: [
        {key: 'device', placeholder: 'R1'},
        {key: 'iface', placeholder: 'g0/1'},
        {key: 'expectUp', kind: 'bool', defaultVal: true},
        {key: 'expectIp', placeholder: '192.168.1.1'},
    ],
    vlan: [
        {key: 'device', placeholder: 'SW1'},
        {key: 'vlanId', kind: 'number', defaultVal: 10},
        {key: 'expectPort', placeholder: 'fa0/1'},
        {key: 'expectMode', placeholder: 'access'},
    ],
    config_line: [
        {key: 'device', placeholder: 'R1'},
        {key: 'contains', placeholder: 'router ospf 1'},
        {key: 'expectMatch', kind: 'bool', defaultVal: true},
    ],
    acl: [
        {key: 'device', placeholder: 'R1'},
        {key: 'aclId', placeholder: '100'},
        {key: 'expectRuleContains', placeholder: 'deny'},
        {key: 'iface', placeholder: 'g0/0'},
    ],
    static_route: [
        {key: 'device', placeholder: 'R1'},
        {key: 'network', placeholder: '10.0.2.0'},
        {key: 'mask', placeholder: '255.255.255.0'},
        {key: 'nextHop', placeholder: '172.16.0.2'},
    ],
    etherchannel: [
        {key: 'device', placeholder: 'SW1'},
        {key: 'group', kind: 'number', defaultVal: 1},
        {key: 'minMembers', kind: 'number', defaultVal: 2},
    ],
    port_security: [
        {key: 'device', placeholder: 'SW1'},
        {key: 'iface', placeholder: 'fa0/1'},
        {key: 'expectEnabled', kind: 'bool', defaultVal: true},
        {key: 'maxMacs', kind: 'number', defaultVal: 1},
    ],
    rip_config: [
        {key: 'device', placeholder: 'R1'},
        {key: 'expectVersion', kind: 'number', defaultVal: 2},
        {key: 'expectNetwork', placeholder: '10.0.0.0'},
    ],
    nat_config: [
        {key: 'device', placeholder: 'R1'},
        {key: 'expectOverload', kind: 'bool', defaultVal: true},
        {key: 'expectInside', placeholder: 'g0/0'},
        {key: 'expectOutside', placeholder: 'g0/1'},
    ],
    gre_tunnel: [
        {key: 'device', placeholder: 'R1'},
        {key: 'iface', placeholder: 'Tunnel0'},
        {key: 'expectSource', placeholder: '203.0.113.1'},
        {key: 'expectDestination', placeholder: '198.51.100.1'},
    ],
    device_count: [
        {key: 'deviceType', placeholder: 'router'},
        {key: 'min', kind: 'number', defaultVal: 1},
        {key: 'max', kind: 'number', defaultVal: 10},
    ],
    link_count: [
        {key: 'cableType', placeholder: 'straight'},
        {key: 'min', kind: 'number', defaultVal: 1},
        {key: 'max', kind: 'number', defaultVal: 20},
    ],
    ospf_neighbor: [
        {key: 'device', placeholder: 'R1'},
        {key: 'expectMinNeighbors', kind: 'number', defaultVal: 1},
    ],
    stp_root: [
        {key: 'device', placeholder: 'SW1'},
        {key: 'expectRoot', kind: 'bool', defaultVal: true},
    ],
    nat_active: [
        {key: 'device', placeholder: 'R1'},
        {key: 'minTranslations', kind: 'number', defaultVal: 1},
    ],
    hsrp_active: [
        {key: 'device', placeholder: 'R1'},
        {key: 'iface', placeholder: 'g0/0'},
        {key: 'expectState', placeholder: 'Active'},
    ],
    wifi_associated: [
        {key: 'device', placeholder: 'LAP1'},
        {key: 'expectAp', placeholder: 'AP1'},
    ],
    ssh: [
        {key: 'src', placeholder: 'PC1'},
        {key: 'dst', placeholder: '10.99.0.1'},
        {key: 'username', placeholder: 'admin'},
        {key: 'password', placeholder: 'netlab2026'},
    ],
    bgp_peer: [
        {key: 'device', placeholder: 'R1'},
        {key: 'expectMinPeers', kind: 'number', defaultVal: 1},
    ],
    tftp_file: [
        {key: 'server', placeholder: 'SRV1'},
        {key: 'filename', placeholder: 'R1-confg'},
    ],
    sniffer_captured: [
        {key: 'device', placeholder: 'SNF'},
        {key: 'minPackets', kind: 'number', defaultVal: 1},
    ],
    vlsm: [
        {key: 'parentCidr', placeholder: '192.168.10.0/24'},
    ],
    'vlsm_plan': [
        {key: 'base', placeholder: '10.20.0.0/22'},
        {key: 'subnets', kind: 'json', placeholder: '[{"hosts":50,"devices":["R1:g0/0","PC1"]}]'},
        {key: 'fixedPrefix', kind: 'number'},
    ],
    'cable_wiring': [
        {key: 'from', placeholder: 'PC1'},
        {key: 'to', placeholder: 'SW1'},
        {key: 'expect', placeholder: 'straight'},
        {key: 'standard', placeholder: 'T568B'},
    ],
    'cable_media': [
        {key: 'from', placeholder: 'SW1'},
        {key: 'to', placeholder: 'SW2'},
        {key: 'category', placeholder: 'fiber_mm,fiber_sm'},
    ],
    'ip_class': [
        {key: 'device', placeholder: 'PC1'},
        {key: 'ipClass', placeholder: 'B'},
        {key: 'scope', placeholder: 'private'},
    ],
    'dns_record': [
        {key: 'server', placeholder: 'SRV'},
        {key: 'name', placeholder: 'www.skola.rs'},
        {key: 'recordType', placeholder: 'A'},
        {key: 'value', placeholder: '192.168.1.100'},
    ],
    'http_vhost': [
        {key: 'server', placeholder: 'SRV'},
        {key: 'host', placeholder: 'blog.skola.rs'},
        {key: 'documentRoot', placeholder: '/var/www/blog'},
    ],
    'proxy_pass': [
        {key: 'server', placeholder: 'PROXY'},
        {key: 'upstream', placeholder: '192.168.1.101,192.168.1.102'},
    ],
    'dhcp_reservation': [
        {key: 'server', placeholder: 'SRV'},
        {key: 'ip', placeholder: '192.168.1.200'},
        {key: 'mac', placeholder: '02:00:5e:aa:bb:02'},
    ],
    'ftp_file': [
        {key: 'server', placeholder: 'SRV'},
        {key: 'filename', placeholder: 'domaci.txt'},
    ],
    ftp: [
        {key: 'src', placeholder: 'PC1'},
        {key: 'dst', placeholder: '192.168.1.100'},
        {key: 'command', placeholder: 'ls'},
        {key: 'username', placeholder: 'ana'},
        {key: 'password', placeholder: 'tajna123'},
        {key: 'mode', placeholder: 'passive'},
        {key: 'expectSuccess', kind: 'bool', defaultVal: true},
    ],
    'vm_network': [
        {key: 'vm', placeholder: 'WEB'},
        {key: 'mode', placeholder: 'bridged'},
        {key: 'network', placeholder: 'lab'},
        {key: 'kind', placeholder: 'vm'},
    ],
    'vm_forward': [
        {key: 'vm', placeholder: 'WEB'},
        {key: 'hostPort', kind: 'number', defaultVal: 8080},
        {key: 'port', kind: 'number', defaultVal: 80},
    ],
    'dhcp_snooping': [
        {key: 'device', placeholder: 'SW1'},
        {key: 'trustedPort', placeholder: 'FastEthernet0/3'},
    ],
    'arp_inspection': [
        {key: 'device', placeholder: 'SW1'},
    ],
    'port_zone': [
        {key: 'device', placeholder: 'FW'},
        {key: 'iface', placeholder: 'g0/2'},
        {key: 'zone', placeholder: 'dmz'},
    ],
    'proxy_block': [
        {key: 'server', placeholder: 'PROXY'},
        {key: 'domain', placeholder: 'www.igre.rs'},
    ],
    'wifi_security': [
        {key: 'device', placeholder: 'AP'},
        {key: 'security', placeholder: 'wpa2'},
        {key: 'hidden', kind: 'bool', defaultVal: false},
        {key: 'macFilter', kind: 'bool', defaultVal: false},
    ],
    'syn_cookies': [
        {key: 'server', placeholder: 'SRV'},
    ],
    'ids_enabled': [
        {key: 'device', placeholder: 'SW1'},
    ],
    'arp_attack': [
        {key: 'attacker', placeholder: 'KALI'},
        {key: 'victim', placeholder: '192.168.1.10'},
        {key: 'gateway', placeholder: '192.168.1.1'},
        {key: 'expectSuccess', kind: 'bool', defaultVal: false},
    ],
    'port_scan': [
        {key: 'attacker', placeholder: 'KALI'},
        {key: 'target', placeholder: '192.168.1.20'},
        {key: 'ids', placeholder: 'SW1'},
        {key: 'expectDetected', kind: 'bool', defaultVal: true},
    ],
    'load_test': [
        {key: 'src', placeholder: 'PC1'},
        {key: 'url', placeholder: 'http://192.168.1.100/'},
        {key: 'requests', kind: 'number', defaultVal: 100},
        {key: 'concurrency', kind: 'number', defaultVal: 10},
        {key: 'minRps', kind: 'number'},
    ],
};

/**
 * Text shown in the input of a field.
 *
 * @param {*} value
 * @returns {string}
 */
function fieldText(value) {
    if (value === undefined) {
        return '';
    }
    return typeof value === 'object' ? JSON.stringify(value) : String(value);
}

/**
 * Value stored in the test for the text of an input. Unfinished JSON is kept as text until it parses.
 *
 * @param {string} kind
 * @param {string} raw
 * @returns {*}
 */
function fieldValue(kind, raw) {
    if (kind === 'number') {
        return Number(raw);
    }
    if (kind === 'json') {
        try {
            return JSON.parse(raw);
        } catch (e) {
            return raw;
        }
    }
    return raw;
}

/**
 * Create a DOM node cleanly without innerHTML.
 *
 * @param {string} tag
 * @param {Object} [opts]
 * @param {Array<Node|string>} [children]
 * @returns {HTMLElement}
 */
function el(tag, opts = {}, children = []) {
    const node = document.createElement(tag);
    if (opts.className) {
        node.className = opts.className;
    }
    if (opts.text !== undefined) {
        node.textContent = String(opts.text);
    }
    if (opts.attrs) {
        for (const [k, v] of Object.entries(opts.attrs)) {
            if (v !== null && v !== undefined) {
                node.setAttribute(k, String(v));
            }
        }
    }
    if (opts.on) {
        for (const [ev, fn] of Object.entries(opts.on)) {
            node.addEventListener(ev, fn);
        }
    }
    for (const c of children) {
        if (typeof c === 'string') {
            node.appendChild(document.createTextNode(c));
        } else if (c) {
            node.appendChild(c);
        }
    }
    return node;
}

/**
 * Initialize the visual test builder above #id_gradingtests.
 *
 * @returns {Promise<void>}
 */
export async function init() {
    const textarea = document.getElementById('id_gradingtests');
    if (!textarea || textarea.dataset.netlabBuilderMounted === '1') {
        return;
    }
    textarea.dataset.netlabBuilderMounted = '1';

    const [addLabel, toggleJsonLabel, removeLabel, weightLabel, labelPlaceholder, runTestsLabel, invalidTopoLabel] =
        await getStrings([
            {key: 'builder_addtest', component: COMPONENT},
            {key: 'builder_togglejson', component: COMPONENT},
            {key: 'builder_remove', component: COMPONENT},
            {key: 'builder_weight', component: COMPONENT},
            {key: 'builder_labelplaceholder', component: COMPONENT},
            {key: 'builder_runtests', component: COMPONENT},
            {key: 'error_invalidtopology', component: COMPONENT},
        ]);

    let tests = [];
    const loadFromTextarea = () => {
        try {
            const parsed = JSON.parse(textarea.value || '[]');
            tests = Array.isArray(parsed) ? parsed : [];
        } catch (e) {
            tests = [];
        }
    };

    const syncToTextarea = () => {
        textarea.value = JSON.stringify(tests, null, 2);
    };

    const container = el('div', {className: 'netlab-test-builder border rounded p-2 mb-2 bg-light'});
    const listEl = el('div', {className: 'netlab-test-builder-list'});

    const render = () => {
        listEl.textContent = '';
        tests.forEach((t, idx) => {
            const typeSelect = el('select', {
                className: 'form-control form-control-sm mr-1 mb-1',
                attrs: {style: 'width:auto;display:inline-block;'},
                on: {
                    change: (ev) => {
                        tests[idx].type = ev.target.value;
                        syncToTextarea();
                        render();
                    },
                },
            });
            Object.keys(TEST_SCHEMAS).forEach((typeName) => {
                const opt = el('option', {text: typeName, attrs: {value: typeName}});
                if (typeName === t.type) {
                    opt.selected = true;
                }
                typeSelect.appendChild(opt);
            });

            const labelInput = el('input', {
                className: 'form-control form-control-sm mr-1 mb-1',
                attrs: {
                    type: 'text',
                    value: t.label || '',
                    placeholder: labelPlaceholder,
                    style: 'width:180px;display:inline-block;',
                },
                on: {
                    input: (ev) => {
                        tests[idx].label = ev.target.value;
                        syncToTextarea();
                    },
                },
            });

            const weightInput = el('input', {
                className: 'form-control form-control-sm mr-1 mb-1',
                attrs: {
                    type: 'number',
                    min: '0',
                    step: '0.5',
                    value: String(t.weight ?? 1),
                    title: weightLabel,
                    style: 'width:68px;display:inline-block;',
                },
                on: {
                    input: (ev) => {
                        tests[idx].weight = Number(ev.target.value) || 1;
                        syncToTextarea();
                    },
                },
            });

            const removeBtn = el('button', {
                className: 'btn btn-sm btn-outline-danger mb-1',
                text: removeLabel,
                attrs: {type: 'button'},
                on: {
                    click: () => {
                        tests.splice(idx, 1);
                        syncToTextarea();
                        render();
                    },
                },
            });

            const paramsWrap = el('div', {className: 'd-flex flex-wrap align-items-center mt-1'});
            const schema = TEST_SCHEMAS[t.type] || [];
            schema.forEach((field) => {
                if (field.kind === 'bool') {
                    const cb = el('input', {
                        className: 'mr-1',
                        attrs: {type: 'checkbox'},
                        on: {
                            change: (ev) => {
                                tests[idx][field.key] = ev.target.checked;
                                syncToTextarea();
                            },
                        },
                    });
                    cb.checked = t[field.key] !== undefined ? Boolean(t[field.key]) : Boolean(field.defaultVal);
                    const lbl = el('label', {className: 'small mr-2 mb-0'}, [cb, field.key]);
                    paramsWrap.appendChild(lbl);
                } else {
                    const val = fieldText(t[field.key]);
                    const inp = el('input', {
                        className: 'form-control form-control-sm mr-1 mb-1',
                        attrs: {
                            type: field.kind === 'number' ? 'number' : 'text',
                            value: val,
                            placeholder: `${field.key} (${field.placeholder || field.defaultVal || ''})`,
                            style: 'width:140px;display:inline-block;',
                        },
                        on: {
                            input: (ev) => {
                                const raw = ev.target.value.trim();
                                if (raw === '') {
                                    delete tests[idx][field.key];
                                } else {
                                    tests[idx][field.key] = fieldValue(field.kind, raw);
                                }
                                syncToTextarea();
                            },
                        },
                    });
                    paramsWrap.appendChild(inp);
                }
            });

            const row = el('div', {className: 'border rounded p-2 mb-1 bg-white'}, [
                el('div', {className: 'd-flex flex-wrap align-items-center'}, [
                    el('span', {className: 'badge badge-secondary mr-1 mb-1', text: t.id || `T${idx + 1}`}),
                    typeSelect,
                    labelInput,
                    weightInput,
                    removeBtn,
                ]),
                paramsWrap,
            ]);
            listEl.appendChild(row);
        });
    };

    const addBtn = el('button', {
        className: 'btn btn-sm btn-primary mr-2',
        text: addLabel,
        attrs: {type: 'button'},
        on: {
            click: () => {
                const nextId = `T${tests.length + 1}`;
                tests.push({id: nextId, type: 'ping', src: 'PC1', dst: '192.168.1.20', expectSuccess: true, weight: 1, label: ''});
                syncToTextarea();
                render();
            },
        },
    });

    textarea.style.display = 'none';
    const toggleJsonBtn = el('button', {
        className: 'btn btn-sm btn-outline-secondary',
        text: toggleJsonLabel,
        attrs: {type: 'button'},
        on: {
            click: () => {
                textarea.style.display = textarea.style.display === 'none' ? '' : 'none';
            },
        },
    });

    const previewEl = el('div', {className: 'netlab-test-builder-preview mt-2'});

    const runTestsBtn = el('button', {
        className: 'btn btn-sm btn-outline-success mr-2',
        text: runTestsLabel,
        attrs: {type: 'button'},
        on: {
            click: () => {
                previewEl.textContent = '';
                const topoField = document.getElementById('id_initialtopology');
                const presetField = document.getElementById('id_preset');
                let topo = null;
                if (topoField && topoField.value.trim()) {
                    try {
                        topo = JSON.parse(topoField.value);
                    } catch (e) {
                        topo = null;
                    }
                }
                if (!topo && presetField && NETLAB_PRESETS[presetField.value]) {
                    topo = NETLAB_PRESETS[presetField.value].topology;
                }
                if (!topo || !Array.isArray(topo.devices)) {
                    previewEl.appendChild(el('div', {className: 'text-danger small', text: invalidTopoLabel}));
                    return;
                }
                const report = gradeTopology(topo, tests);
                const pct = Math.round((report.fraction || 0) * 100);
                previewEl.appendChild(el('div', {
                    className: 'small font-weight-bold mb-1',
                    text: `${report.passedCount}/${report.totalCount} (${pct}%)`,
                }));
                const ul = el('ul', {className: 'mb-0 pl-3 small'});
                (report.results || []).forEach((r) => {
                    ul.appendChild(el('li', {
                        className: r.passed ? 'text-success' : 'text-danger',
                        text: `${r.passed ? '✓' : '✕'} ${r.label || r.id}: ${r.detail || ''}`,
                    }));
                });
                previewEl.appendChild(ul);
            },
        },
    });

    container.appendChild(listEl);
    container.appendChild(el('div', {className: 'mt-2'}, [addBtn, runTestsBtn, toggleJsonBtn]));
    container.appendChild(previewEl);
    textarea.parentNode.insertBefore(container, textarea);

    textarea.addEventListener('change', () => {
        loadFromTextarea();
        render();
    });

    loadFromTextarea();
    render();
}
