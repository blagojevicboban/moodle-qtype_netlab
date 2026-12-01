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

/**
 * Strings for component 'qtype_netlab', language 'sr_cr'.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojevic
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['allowtopologyedit'] = 'Дозволи ученицима додавање/брисање уређаја и каблова';
$string['gradingtests'] = 'Тестови за аутоматско оцењивање (JSON)';
$string['initialtopology'] = 'Прилагођена почетна топологија (netlab/v1 JSON, опционо)';
$string['noresponse'] = 'Мрежна конфигурација није предата';
$string['pleaseconfigurenetwork'] = 'Подесите мрежу у симулатору пре предаје одговора.';
$string['pluginname'] = 'NetLab симулација мреже';
$string['pluginname_help'] = 'Ученици граде, конфигуришу или поправљају рачунарску мрежу (GUI + Cisco IOS CLI), а систем их аутоматски оцењује на основу конективности, VLSM подмрежавања и стања протокола.';
$string['pluginnameadding'] = 'Додавање NetLab питања';
$string['pluginnameediting'] = 'Измена NetLab питања';
$string['pluginnamesummary'] = 'Интерактивно питање за рачунарске мреже по угледу на Cisco Packet Tracer са аутоматским оцењивањем.';
$string['preset'] = 'Основни шаблон топологије';
$string['preset_basic_lan'] = 'Основни LAN (Switch + 3 PC)';
$string['preset_dhcp_web'] = 'DHCP Relay + DNS + HTTP + ACL';
$string['preset_ospf'] = 'OSPFv2 (3 рутера)';
$string['preset_roas'] = 'VLAN + Router-on-a-Stick';
$string['preset_stp'] = 'STP (802.1D) заштита од петље';
$string['preset_troubleshooting'] = 'Troubleshooting вежба (2 квара)';
$string['privacy:metadata'] = 'Тип питања NetLab не чува личне податке ван стандардних Moodle покушаја на квизу.';
