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
 * Strings for component 'qtype_netlab', language 'sr_lt'.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojevic
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['allowtopologyedit'] = 'Dozvoli učenicima dodavanje/brisanje uređaja i kablova';
$string['builder_addtest'] = '+ Dodaj test za ocenjivanje';
$string['builder_labelplaceholder'] = 'Opis testa';
$string['builder_remove'] = 'Ukloni';
$string['builder_togglejson'] = 'Prikaži/sakrij JSON';
$string['builder_weight'] = 'Težina';
$string['gradingtests'] = 'Testovi za automatsko ocenjivanje (JSON)';
$string['initialtopology'] = 'Prilagođena početna topologija (netlab/v1 JSON, opciono)';
$string['noresponse'] = 'Mrežna konfiguracija nije predata';
$string['personalvalues'] = 'Lične vrednosti po učeniku: {net:base/22} daje nasumičnu mrežu, {num:hosts:50-200} nasumičan broj; ponovo se navode kao {net:base}, {num:hosts}, {mask:base} i {host:base+1}. Rade u tekstu pitanja, početnoj topologiji i proverama za ocenjivanje.';
$string['pleaseconfigurenetwork'] = 'Podesite mrežu u simulatoru pre predaje odgovora.';
$string['pluginname'] = 'NetLab simulacija mreže';
$string['pluginname_help'] = 'Učenici grade, konfigurišu ili popravljaju računarsku mrežu (GUI + mrežni CLI), a sistem ih automatski ocenjuje na osnovu konektivnosti, VLSM podmrežavanja i stanja protokola.';
$string['pluginnameadding'] = 'Dodavanje NetLab pitanja';
$string['pluginnameediting'] = 'Izmena NetLab pitanja';
$string['pluginnamesummary'] = 'Interaktivno pitanje za simulaciju računarskih mreža sa automatskim ocenjivanjem.';
$string['preset'] = 'Osnovni šablon topologije';
$string['preset_acl_http'] = 'Proširena ACL (blokada HTTP-a, dozvola Ping-a)';
$string['preset_ap_modes'] = 'Režimi pristupne tačke: AP, repetitor, klijent';
$string['preset_arp_mitm'] = 'ARP spoofing i ARP inspekcija';
$string['preset_basic_lan'] = 'Osnovni LAN (Switch + 3 PC)';
$string['preset_cable_choice'] = 'Izbor kabla: dužina i smetnje';
$string['preset_cable_crossover'] = 'Izrada kabla: ukršteni';
$string['preset_cable_straight'] = 'Izrada kabla: pravi';
$string['preset_cable_troubleshoot'] = 'Tester kabla: pronađi neispravan kabl';
$string['preset_capstone_cafe'] = 'Projekat: internet kafe';
$string['preset_cdp_lldp'] = 'CDP and LLDP Neighbor Discovery';
$string['preset_connect_two_lans'] = 'Poveži dve LAN mreže ruterom';
$string['preset_dhcp_dora'] = 'DHCP: DORA poruke i rezervacija';
$string['preset_dhcp_snooping'] = 'Lažni DHCP server i DHCP snooping';
$string['preset_dhcp_web'] = 'DHCP Relay + DNS + HTTP + ACL';
$string['preset_dns_hierarchy'] = 'DNS hijerarhija: root, .rs, skola.rs';
$string['preset_dns_mail_mx'] = 'DNS MX zapis i pošta';
$string['preset_ebgp'] = 'eBGP između dva autonomna sistema';
$string['preset_eigrp'] = 'EIGRP Dynamic Routing (AS 100)';
$string['preset_email_imap'] = 'Korisnički servisi: IMAP uz POP3';
$string['preset_etherchannel'] = 'EtherChannel (LACP) agregacija linkova';
$string['preset_file_service_ftp'] = 'Fajl servis: FTP (aktivni i pasivni)';
$string['preset_firewall_dmz'] = 'Firewall i DMZ: objavi samo veb server';
$string['preset_gre'] = 'GRE Tunel (Site-to-Site preko ISP-a)';
$string['preset_hsrp'] = 'HSRP redundansa gateway-a (Active/Standby)';
$string['preset_http_load_test'] = 'Test opterećenja veb servisa';
$string['preset_http_vhosts'] = 'Veb server: virtuelni hostovi';
$string['preset_intervlan'] = 'Traditional Inter-VLAN Routing (One Cable per VLAN)';
$string['preset_ipv4_classes'] = 'IPv4 klase adresa A, B i C';
$string['preset_ipv6'] = 'IPv6 Dual-Stack + NDP + EUI-64';
$string['preset_l3_svi'] = 'L3 Switch Inter-VLAN rutiranje (SVI)';
$string['preset_nat_pat'] = 'NAT / PAT Overload ka ISP-u';
$string['preset_ops_sniffer'] = 'Packet Sniffer + Syslog + TFTP + Email';
$string['preset_ospf'] = 'OSPFv2 (3 rutera)';
$string['preset_ospfv3'] = 'IPv6 Routing: OSPFv3 and SLAAC';
$string['preset_port_scan_ids'] = 'Skeniranje portova i IDS';
$string['preset_portsec_ssh'] = 'Port Security + SSH upravljanje';
$string['preset_proxy_filter'] = 'Proksi server sa filtriranjem domena';
$string['preset_public_private_nat'] = 'Javne i privatne adrese: zašto treba NAT';
$string['preset_reverse_proxy'] = 'Reverzni proksi i balansiranje';
$string['preset_ripv2'] = 'RIPv2 dinamičko rutiranje (Hop Count)';
$string['preset_roas'] = 'VLAN + Router-on-a-Stick';
$string['preset_school'] = 'Project: Small School (VLAN + DHCP + NAT + ACL)';
$string['preset_static_nat'] = 'Static NAT (Web Server Behind the Router)';
$string['preset_static_routing'] = 'Statičko rutiranje (2 rutera, 3 mreže)';
$string['preset_std_acl'] = 'Standard ACL (Only the Admin Reaches the Server)';
$string['preset_stp'] = 'STP (802.1D) zaštita od petlje';
$string['preset_subnet_fixed'] = 'Podmrežavanje: fiksna maska';
$string['preset_subnet_vlsm_personal'] = 'Podmrežavanje: VLSM plan sa ličnim vrednostima';
$string['preset_tcp_handshake'] = 'TCP: trostruko rukovanje';
$string['preset_topology_bus'] = 'Topologija: magistrala';
$string['preset_topology_extended_star'] = 'Topologija: proširena zvezda';
$string['preset_topology_mesh'] = 'Topologija: potpuna mreža';
$string['preset_topology_ring'] = 'Topologija: prsten';
$string['preset_topology_star'] = 'Topologija: zvezda';
$string['preset_troubleshooting'] = 'Troubleshooting 1 (ruter i gateway)';
$string['preset_troubleshooting_dhcp'] = 'Dijagnostika DHCP-a: relay, opseg i gateway';
$string['preset_troubleshooting_dns'] = 'Dijagnostika DNS-a: pogrešan zapis';
$string['preset_troubleshooting_vlan'] = 'Troubleshooting 2 (VLAN i trunk)';
$string['preset_udp_dns'] = 'UDP: DNS upit bez rukovanja';
$string['preset_vlan_trunk'] = 'VLAN + 802.1Q Trunk (2 sviča)';
$string['preset_vlsm'] = 'VLSM podmrežavanje (/26, /27, /30)';
$string['preset_vm_bridged_service'] = 'Dijagnostika VM: veb server koji LAN ne vidi';
$string['preset_vm_internal_lab'] = 'Umrežavanje VM-ova: internal mreža sa DHCP-om';
$string['preset_vm_nat_forward'] = 'VM iza NAT-a: prosleđivanje porta';
$string['preset_vm_network_modes'] = 'Virtuelne mašine: režimi mreže';
$string['preset_vm_vs_container'] = 'VM i kontejneri: deljeno jezgro i mapiranje portova';
$string['preset_vrrp'] = 'VRRP Gateway Redundancy (Master/Backup)';
$string['preset_wifi'] = 'Wi-Fi (WPA2-PSK) + DHCP + Web Server';
$string['preset_wifi_hardening'] = 'Zaštita bežične mreže: WEP, skriven SSID, MAC filter';
$string['privacy:metadata'] = 'Tip pitanja NetLab ne čuva lične podatke van standardnih Moodle pokušaja na kvizu.';
