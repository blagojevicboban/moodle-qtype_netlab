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
$string['builder_addtest'] = '+ Додај тест за оцењивање';
$string['builder_labelplaceholder'] = 'Опис теста';
$string['builder_remove'] = 'Уклони';
$string['builder_togglejson'] = 'Прикажи/сакриј JSON';
$string['builder_weight'] = 'Тежина';
$string['gradingtests'] = 'Тестови за аутоматско оцењивање (JSON)';
$string['initialtopology'] = 'Прилагођена почетна топологија (netlab/v1 JSON, опционо)';
$string['noresponse'] = 'Мрежна конфигурација није предата';
$string['personalvalues'] = 'Личне вредности по ученику: {net:base/22} даје насумичну мрежу, {num:hosts:50-200} насумичан број; поново се наводе као {net:base}, {num:hosts}, {mask:base} и {host:base+1}. Раде у тексту питања, почетној топологији и проверама за оцењивање.';
$string['pleaseconfigurenetwork'] = 'Подесите мрежу у симулатору пре предаје одговора.';
$string['pluginname'] = 'NetLab симулација мреже';
$string['pluginname_help'] = 'Ученици граде, конфигуришу или поправљају рачунарску мрежу (GUI + мрежни CLI), а систем их аутоматски оцењује на основу конективности, VLSM подмрежавања и стања протокола.';
$string['pluginnameadding'] = 'Додавање NetLab питања';
$string['pluginnameediting'] = 'Измена NetLab питања';
$string['pluginnamesummary'] = 'Интерактивно питање за симулацију рачунарских мрежа са аутоматским оцењивањем.';
$string['preset'] = 'Основни шаблон топологије';
$string['preset_acl_http'] = 'Проширена ACL (блокада HTTP-а, дозвола Ping-а)';
$string['preset_ap_modes'] = 'Режими приступне тачке: AP, репетитор, клијент';
$string['preset_arp_mitm'] = 'ARP споофинг и ARP инспекција';
$string['preset_basic_lan'] = 'Основни LAN (Switch + 3 PC)';
$string['preset_cable_choice'] = 'Избор кабла: дужина и сметње';
$string['preset_cable_crossover'] = 'Израда кабла: укрштени';
$string['preset_cable_straight'] = 'Израда кабла: прави';
$string['preset_cable_troubleshoot'] = 'Тестер кабла: пронађи неисправан кабл';
$string['preset_capstone_cafe'] = 'Пројекат: интернет кафе';
$string['preset_cdp_lldp'] = 'CDP and LLDP Neighbor Discovery';
$string['preset_connect_two_lans'] = 'Повежи две LAN мреже рутером';
$string['preset_dhcp_dora'] = 'DHCP: DORA поруке и резервација';
$string['preset_dhcp_snooping'] = 'Лажни DHCP сервер и DHCP сноопинг';
$string['preset_dhcp_web'] = 'DHCP Relay + DNS + HTTP + ACL';
$string['preset_dns_hierarchy'] = 'DNS хијерархија: роот, .рс, скола.рс';
$string['preset_dns_mail_mx'] = 'DNS MX запис и пошта';
$string['preset_ebgp'] = 'eBGP између два аутономна система';
$string['preset_eigrp'] = 'EIGRP Dynamic Routing (AS 100)';
$string['preset_email_imap'] = 'Кориснички сервиси: IMAP уз POP3';
$string['preset_etherchannel'] = 'EtherChannel (LACP) агрегација линкова';
$string['preset_file_service_ftp'] = 'Фајл сервис: FTP (активни и пасивни)';
$string['preset_firewall_dmz'] = 'Firewall и DMZ: објави само веб сервер';
$string['preset_gre'] = 'GRE Тунел (Site-to-Site преко ISP-а)';
$string['preset_hsrp'] = 'HSRP редунданса gateway-а (Active/Standby)';
$string['preset_http_load_test'] = 'Тест оптерећења веб сервиса';
$string['preset_http_vhosts'] = 'Веб сервер: виртуелни хостови';
$string['preset_intervlan'] = 'Traditional Inter-VLAN Routing (One Cable per VLAN)';
$string['preset_ipv4_classes'] = 'IPv4 класе адреса А, Б и Ц';
$string['preset_ipv6'] = 'IPv6 Dual-Stack + NDP + EUI-64';
$string['preset_l3_svi'] = 'L3 Switch Inter-VLAN рутирање (SVI)';
$string['preset_nat_pat'] = 'NAT / PAT Overload ка ISP-у';
$string['preset_ops_sniffer'] = 'Packet Sniffer + Syslog + TFTP + Email';
$string['preset_ospf'] = 'OSPFv2 (3 рутера)';
$string['preset_ospfv3'] = 'IPv6 Routing: OSPFv3 and SLAAC';
$string['preset_port_scan_ids'] = 'Скенирање портова и IDS';
$string['preset_portsec_ssh'] = 'Port Security + SSH управљање';
$string['preset_proxy_filter'] = 'Прокси сервер са филтрирањем домена';
$string['preset_public_private_nat'] = 'Јавне и приватне адресе: зашто треба NAT';
$string['preset_reverse_proxy'] = 'Реверзни прокси и балансирање';
$string['preset_ripv2'] = 'RIPv2 динамичко рутирање (Hop Count)';
$string['preset_roas'] = 'VLAN + Router-on-a-Stick';
$string['preset_school'] = 'Project: Small School (VLAN + DHCP + NAT + ACL)';
$string['preset_static_nat'] = 'Static NAT (Web Server Behind the Router)';
$string['preset_static_routing'] = 'Статичко рутирање (2 рутера, 3 мреже)';
$string['preset_std_acl'] = 'Standard ACL (Only the Admin Reaches the Server)';
$string['preset_stp'] = 'STP (802.1D) заштита од петље';
$string['preset_subnet_fixed'] = 'Подмрежавање: фиксна маска';
$string['preset_subnet_vlsm_personal'] = 'Подмрежавање: VLSM план са личним вредностима';
$string['preset_tcp_handshake'] = 'TCP: троструко руковање';
$string['preset_topology_bus'] = 'Топологија: магистрала';
$string['preset_topology_extended_star'] = 'Топологија: проширена звезда';
$string['preset_topology_mesh'] = 'Топологија: потпуна мрежа';
$string['preset_topology_ring'] = 'Топологија: прстен';
$string['preset_topology_star'] = 'Топологија: звезда';
$string['preset_troubleshooting'] = 'Troubleshooting 1 (рутер и gateway)';
$string['preset_troubleshooting_dhcp'] = 'Дијагностика DHCP-а: relay, опсег и gateway';
$string['preset_troubleshooting_dns'] = 'Дијагностика DNS-а: погрешан запис';
$string['preset_troubleshooting_vlan'] = 'Troubleshooting 2 (VLAN и trunk)';
$string['preset_udp_dns'] = 'UDP: DNS упит без руковања';
$string['preset_vlan_trunk'] = 'VLAN + 802.1Q Trunk (2 свича)';
$string['preset_vlsm'] = 'VLSM подмрежавање (/26, /27, /30)';
$string['preset_vm_bridged_service'] = 'Дијагностика VM: веб сервер који LAN не види';
$string['preset_vm_internal_lab'] = 'Умрежавање VM-ова: internal мрежа са DHCP-ом';
$string['preset_vm_nat_forward'] = 'VM иза NAT-а: прослеђивање порта';
$string['preset_vm_network_modes'] = 'Виртуелне машине: режими мреже';
$string['preset_vm_vs_container'] = 'VM и контејнери: дељено језгро и мапирање портова';
$string['preset_vrrp'] = 'VRRP Gateway Redundancy (Master/Backup)';
$string['preset_wifi'] = 'Wi-Fi (WPA2-PSK) + DHCP + Web Server';
$string['preset_wifi_hardening'] = 'Заштита бежичне мреже: WEP, скривен SSID, MAC филтер';
$string['privacy:metadata'] = 'Тип питања NetLab не чува личне податке ван стандардних Moodle покушаја на квизу.';
