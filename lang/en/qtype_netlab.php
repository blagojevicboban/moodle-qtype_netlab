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
 * Strings for component 'qtype_netlab', language 'en'.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojevic
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['allowtopologyedit'] = 'Allow students to add/remove devices and cables';
$string['builder_addtest'] = '+ Add grading test';
$string['builder_labelplaceholder'] = 'Test description';
$string['builder_remove'] = 'Remove';
$string['builder_togglejson'] = 'Toggle raw JSON';
$string['builder_weight'] = 'Weight';
$string['gradingtests'] = 'Grading assertions (JSON)';
$string['initialtopology'] = 'Custom initial topology (netlab/v1 JSON, optional)';
$string['noresponse'] = 'No network configuration submitted';
$string['personalvalues'] = 'Personal values per student: {net:base/22} gives a random network, {num:hosts:50-200} a random number; refer to them again as {net:base}, {num:hosts}, {mask:base} and {host:base+1}. They work in the question text, the initial topology and the grading assertions.';
$string['pleaseconfigurenetwork'] = 'Please interact with the network simulator before submitting.';
$string['pluginname'] = 'NetLab Network Simulation';
$string['pluginname_help'] = 'Students build, configure, or troubleshoot a live computer network (GUI + Network OS CLI) and are graded automatically on connectivity, VLSM subnetting, and protocol state.';
$string['pluginnameadding'] = 'Adding a NetLab Network Simulation question';
$string['pluginnameediting'] = 'Editing a NetLab Network Simulation question';
$string['pluginnamesummary'] = 'Interactive computer networking simulation question with automatic grading.';
$string['preset'] = 'Base topology preset';
$string['preset_acl_http'] = 'Extended ACL (Block HTTP, Allow Ping)';
$string['preset_ap_modes'] = 'Access Point Modes: AP, Repeater, Client';
$string['preset_arp_mitm'] = 'ARP Spoofing and ARP Inspection';
$string['preset_basic_lan'] = 'Basic LAN (Switch + 3 PCs)';
$string['preset_cable_choice'] = 'Choosing a Cable: Length and Interference';
$string['preset_cable_crossover'] = 'Cable Making: Crossover';
$string['preset_cable_straight'] = 'Cable Making: Straight-Through';
$string['preset_cable_troubleshoot'] = 'Cable Tester: Find the Faulty Cable';
$string['preset_capstone_cafe'] = 'Project: an Internet Cafe';
$string['preset_cdp_lldp'] = 'CDP and LLDP Neighbor Discovery';
$string['preset_connect_two_lans'] = 'Connect Two LANs with a Router';
$string['preset_dhcp_dora'] = 'DHCP: DORA Messages and a Reservation';
$string['preset_dhcp_snooping'] = 'A Rogue DHCP Server and DHCP Snooping';
$string['preset_dhcp_web'] = 'DHCP Relay + DNS + HTTP + ACL';
$string['preset_dns_hierarchy'] = 'DNS Hierarchy: Root, .rs, skola.rs';
$string['preset_dns_mail_mx'] = 'DNS MX Record and Mail';
$string['preset_ebgp'] = 'eBGP Between Two Autonomous Systems';
$string['preset_eigrp'] = 'EIGRP Dynamic Routing (AS 100)';
$string['preset_email_imap'] = 'User Services: IMAP next to POP3';
$string['preset_etherchannel'] = 'EtherChannel (LACP) Link Aggregation';
$string['preset_file_service_ftp'] = 'File Service: FTP (Active and Passive)';
$string['preset_firewall_dmz'] = 'Firewall and DMZ: Publish Only the Web Server';
$string['preset_gre'] = 'GRE Tunnel (Site-to-Site over ISP)';
$string['preset_hsrp'] = 'HSRP Gateway Redundancy (Active/Standby)';
$string['preset_http_load_test'] = 'Load Test of a Web Service';
$string['preset_http_vhosts'] = 'Web Server: Virtual Hosts and the Access Log';
$string['preset_intervlan'] = 'Traditional Inter-VLAN Routing (One Cable per VLAN)';
$string['preset_ipv4_classes'] = 'IPv4 Address Classes A, B and C';
$string['preset_ipv6'] = 'IPv6 Dual-Stack + NDP + EUI-64';
$string['preset_l3_svi'] = 'L3 Switch Inter-VLAN Routing (SVI)';
$string['preset_nat_pat'] = 'NAT / PAT Overload to ISP';
$string['preset_ops_sniffer'] = 'Packet Sniffer + Syslog + TFTP + Email';
$string['preset_ospf'] = 'OSPFv2 (3 Routers)';
$string['preset_ospfv3'] = 'IPv6 Routing: OSPFv3 and SLAAC';
$string['preset_port_scan_ids'] = 'Port Scanning and an IDS';
$string['preset_portsec_ssh'] = 'Port Security + SSH Management';
$string['preset_proxy_filter'] = 'A Proxy Server that Filters Domains';
$string['preset_public_private_nat'] = 'Public and Private Addresses: Why NAT';
$string['preset_reverse_proxy'] = 'Reverse Proxy and Load Balancing';
$string['preset_ripv2'] = 'RIPv2 Dynamic Routing (Hop Count)';
$string['preset_roas'] = 'VLAN + Router-on-a-Stick';
$string['preset_school'] = 'Project: Small School (VLAN + DHCP + NAT + ACL)';
$string['preset_static_nat'] = 'Static NAT (Web Server Behind the Router)';
$string['preset_static_routing'] = 'Static Routing (2 Routers, 3 Networks)';
$string['preset_std_acl'] = 'Standard ACL (Only the Admin Reaches the Server)';
$string['preset_stp'] = 'STP (802.1D) Loop Prevention';
$string['preset_subnet_fixed'] = 'Subnetting: Fixed Length Mask';
$string['preset_subnet_vlsm_personal'] = 'Subnetting: VLSM Plan with Personal Values';
$string['preset_tcp_handshake'] = 'TCP: Three-Way Handshake';
$string['preset_topology_bus'] = 'Topology: Bus';
$string['preset_topology_extended_star'] = 'Topology: Extended Star';
$string['preset_topology_mesh'] = 'Topology: Full Mesh';
$string['preset_topology_ring'] = 'Topology: Ring';
$string['preset_topology_star'] = 'Topology: Star';
$string['preset_troubleshooting'] = 'Troubleshooting Lab 1 (Router & Gateway)';
$string['preset_troubleshooting_dhcp'] = 'DHCP Troubleshooting: Relay, Pool and Gateway';
$string['preset_troubleshooting_dns'] = 'DNS Troubleshooting: a Wrong Record';
$string['preset_troubleshooting_vlan'] = 'Troubleshooting Lab 2 (VLAN & Trunk)';
$string['preset_udp_dns'] = 'UDP: DNS Query without a Handshake';
$string['preset_vlan_trunk'] = 'VLAN + 802.1Q Trunk (2 Switches)';
$string['preset_vlsm'] = 'VLSM Subnetting (/26, /27, /30)';
$string['preset_vm_bridged_service'] = 'VM Troubleshooting: a Web Server the LAN Cannot See';
$string['preset_vm_internal_lab'] = 'Connecting VMs: an Internal Network with DHCP';
$string['preset_vm_nat_forward'] = 'A VM behind NAT: Port Forwarding';
$string['preset_vm_network_modes'] = 'Virtual Machines: Network Modes';
$string['preset_vm_vs_container'] = 'VMs and Containers: a Shared Kernel and Port Mapping';
$string['preset_vrrp'] = 'VRRP Gateway Redundancy (Master/Backup)';
$string['preset_wifi'] = 'Wi-Fi (WPA2-PSK) + DHCP + Web Server';
$string['preset_wifi_hardening'] = 'Hardening a Wireless Network: WEP, Hidden SSID, MAC Filter';
$string['privacy:metadata'] = 'The NetLab question type does not store any personal data outside Moodle core question attempts.';
