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
$string['builder_runtests'] = 'Test grading';
$string['builder_togglejson'] = 'Toggle raw JSON';
$string['builder_weight'] = 'Weight';
$string['cachedef_grades'] = 'Server-verified NetLab runner grades';
$string['error_invalidtests'] = 'Grading assertions must be a valid JSON array.';
$string['error_invalidtopology'] = 'Custom initial topology must be valid netlab/v1 JSON with a devices array.';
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
$string['privacy:metadata:runner'] = 'When a CodeLab Runner is configured for exam verification, or the connection key of CodeLab is used, the submitted topology JSON is sent to it for deterministic grading.';
$string['privacy:metadata:runner:site'] = 'A short identifier of the Moodle site, made from its address or given in the connection key.';
$string['privacy:metadata:runner:topology'] = 'The submitted NetLab topology JSON.';
$string['runnersecret'] = 'Runner shared secret';
$string['runnersecret_desc'] = 'HMAC-SHA256 secret shared with the CodeLab Runner service.';
$string['runnertimeout'] = 'Runner timeout (seconds)';
$string['runnertimeout_desc'] = 'Maximum time in seconds to wait for the server-side NetLab runner.';
$string['runnerurl'] = 'CodeLab Runner URL (optional)';
$string['runnerurl_desc'] = 'Address of a CodeLab Runner 0.45.0 or newer (POST /netlab/grade). It simulates the submitted network on the server, so ping, routing and other dynamic checks do not depend on the browser of the student. If the runner does not answer, the results of the browser are used. Leave empty to use only those results, unless the connection key of CodeLab is used (below).';
$string['starter_192_168_1_200_is_reserved_for_pc2'] = '192.168.1.200 is reserved for PC2';
$string['starter_a_scan_of_the_server_is_detected'] = 'A scan of the server is detected';
$string['starter_a_shielded_or_optical_cable_next_to_the'] = 'A shielded or optical cable next to the motors';
$string['starter_adminpc_authenticates_via_ssh'] = 'AdminPC authenticates via SSH';
$string['starter_arp_inspection_is_on'] = 'ARP inspection is on';
$string['starter_arp_spoofing_of_pc1_fails'] = 'ARP spoofing of PC1 fails';
$string['starter_assign_sw2_fa0_1_to_vlan_10'] = 'Assign SW2 fa0/1 to VLAN 10';
$string['starter_dns_resolves_www_tsp_edu_rs'] = 'DNS resolves www.tsp.edu.rs';
$string['starter_domaci_txt_is_uploaded_to_the_ftp_server'] = 'domaci.txt is uploaded to the FTP server';
$string['starter_enable_r1_g0_1'] = 'Enable R1 g0/1';
$string['starter_enable_trunk_sw2_g0_1'] = 'Enable trunk SW2 g0/1';
$string['starter_ext_opens_the_web_server_through_static_nat'] = 'EXT opens the web server through static NAT';
$string['starter_hq_pc_pings_branch_pc_through_gre_tunnel0'] = 'HQ-PC pings Branch-PC through GRE Tunnel0';
$string['starter_http_200_ok_from_webserver'] = 'HTTP 200 OK from WebServer';
$string['starter_http_blocked_by_extended_acl'] = 'HTTP blocked by Extended ACL';
$string['starter_icmp_ping_permitted'] = 'ICMP ping permitted';
$string['starter_inter_vlan_ping_pc1_pc2'] = 'Inter-VLAN ping PC1 -> PC2';
$string['starter_ipv6_ping_pc1_pc2'] = 'IPv6 ping PC1 -> PC2';
$string['starter_ipv6_ping_pc1_pc2_over_ospfv3'] = 'IPv6 ping PC1 -> PC2 over OSPFv3';
$string['starter_lap_gets_an_address_over_wi_fi'] = 'LAP gets an address over Wi-Fi';
$string['starter_lap_uses_the_repeater_ap2'] = 'LAP uses the repeater AP2';
$string['starter_laptop1_associated_with_wifi_ap'] = 'Laptop1 associated with WiFi-AP';
$string['starter_laptop1_gets_dhcp_lease_over_wi_fi'] = 'Laptop1 gets DHCP lease over Wi-Fi';
$string['starter_laptop1_reaches_web_portal'] = 'Laptop1 reaches Web portal';
$string['starter_loop_free_l2_connectivity'] = 'Loop-free L2 connectivity';
$string['starter_mx_record_of_skola_rs_points_to_mail'] = 'MX record of skola.rs points to mail.skola.rs';
$string['starter_non_overlapping_vlsm_allocation_inside_192_168_10'] = 'Non-overlapping VLSM allocation inside 192.168.10.0/24';
$string['starter_optical_fiber_between_the_buildings'] = 'Optical fiber between the buildings';
$string['starter_ospf_prefers_gigabit_path_via_r2'] = 'OSPF prefers Gigabit path via R2';
$string['starter_pat_is_configured_on_r1'] = 'PAT is configured on R1';
$string['starter_pc1_cable_is_straight_through_t568b'] = 'PC1 cable is straight-through T568B';
$string['starter_pc1_does_not_see_the_vm_behind_nat'] = 'PC1 does not see the VM behind NAT';
$string['starter_pc1_gets_a_page_through_the_proxy'] = 'PC1 gets a page through the proxy';
$string['starter_pc1_gets_an_address'] = 'PC1 gets an address';
$string['starter_pc1_gets_dhcp_lease_via_relay'] = 'PC1 gets DHCP lease via Relay';
$string['starter_pc1_opens_blog_skola_rs'] = 'PC1 opens blog.skola.rs';
$string['starter_pc1_opens_the_school_site'] = 'PC1 opens the school site';
$string['starter_pc1_opens_the_web_page_over_tcp'] = 'PC1 opens the web page over TCP';
$string['starter_pc1_opens_the_web_server_of_the_vm'] = 'PC1 opens the web server of the VM';
$string['starter_pc1_opens_the_web_server_through_the_host'] = 'PC1 opens the web server through the host';
$string['starter_pc1_opens_web2_through_the_host'] = 'PC1 opens web2 through the host';
$string['starter_pc1_opens_www_skola_rs'] = 'PC1 opens www.skola.rs';
$string['starter_pc1_pings_pc2'] = 'PC1 pings PC2';
$string['starter_pc1_pings_pc2_across_etherchannel'] = 'PC1 pings PC2 across EtherChannel';
$string['starter_pc1_pings_pc2_in_vlan_10'] = 'PC1 pings PC2 in VLAN 10';
$string['starter_pc1_pings_pc2_via_ripv2'] = 'PC1 pings PC2 via RIPv2';
$string['starter_pc1_pings_pc3'] = 'PC1 pings PC3';
$string['starter_pc1_pings_pc3_over_eigrp_routes'] = 'PC1 pings PC3 over EIGRP routes';
$string['starter_pc1_reaches_coresrv_through_the_vrrp_gateway'] = 'PC1 reaches CoreSrv through the VRRP gateway';
$string['starter_pc1_reaches_coresrv_via_vip'] = 'PC1 reaches CoreSrv via VIP';
$string['starter_pc1_reaches_isp'] = 'PC1 reaches ISP';
$string['starter_pc1_reaches_opsserver'] = 'PC1 reaches OpsServer';
$string['starter_pc1_reaches_r2_through_both_switches'] = 'PC1 reaches R2 through both switches';
$string['starter_pc1_reaches_the_isp_through_pat'] = 'PC1 reaches the ISP through PAT';
$string['starter_pc1_reaches_the_mail_server'] = 'PC1 reaches the mail server';
$string['starter_pc1_reaches_the_provider'] = 'PC1 reaches the provider';
$string['starter_pc1_reaches_the_server_behind_the_router'] = 'PC1 reaches the server behind the router';
$string['starter_pc1_resolves_mail_skola_rs'] = 'PC1 resolves mail.skola.rs';
$string['starter_pc1_resolves_the_name_over_udp'] = 'PC1 resolves the name over UDP';
$string['starter_pc1_resolves_www_skola_rs_through_the_resolver'] = 'PC1 resolves www.skola.rs through the resolver';
$string['starter_pc1_sees_the_bridged_vm'] = 'PC1 sees the bridged VM';
$string['starter_pc1_still_reaches_the_gateway'] = 'PC1 still reaches the gateway';
$string['starter_pc2_gets_an_address'] = 'PC2 gets an address';
$string['starter_pc_a1_has_a_private_class_a_address'] = 'PC-A1 has a private class A address';
$string['starter_pc_a_pings_pc_b'] = 'PC-A pings PC-B';
$string['starter_pc_as1_reaches_cloudsrv'] = 'PC-AS1 reaches CloudSrv';
$string['starter_pc_b1_has_a_private_class_b_address'] = 'PC-B1 has a private class B address';
$string['starter_pc_c1_has_a_private_class_c_address'] = 'PC-C1 has a private class C address';
$string['starter_port_8080_of_the_host_leads_to_port'] = 'Port 8080 of the host leads to port 80 of WEB';
$string['starter_r1_establishes_ebgp_peer_with_isp'] = 'R1 establishes eBGP peer with ISP';
$string['starter_r1_forms_2_full_ospf_neighbors'] = 'R1 forms 2 FULL OSPF neighbors';
$string['starter_r1_g0_0_is_up_with_192_168'] = 'R1 g0/0 is up with 192.168.10.1';
$string['starter_r1_g0_1_is_up_with_192_168'] = 'R1 g0/1 is up with 192.168.20.1';
$string['starter_r1_is_hsrp_active'] = 'R1 is HSRP Active';
$string['starter_r1_records_pat_translation'] = 'R1 records PAT translation';
$string['starter_r1_translates_the_addresses_of_the_cafe'] = 'R1 translates the addresses of the cafe';
$string['starter_route_passes_via_r2'] = 'Route passes via R2';
$string['starter_same_vlan_10_connectivity'] = 'Same VLAN (10) connectivity';
$string['starter_sniffer1_captures_traffic'] = 'Sniffer1 captures traffic';
$string['starter_snooping_trusts_only_the_port_of_the_real'] = 'Snooping trusts only the port of the real server';
$string['starter_students_reach_the_internet_through_pat'] = 'Students reach the Internet through PAT';
$string['starter_svi_inter_vlan_ping'] = 'SVI Inter-VLAN ping';
$string['starter_sw1_is_stp_root_bridge'] = 'SW1 is STP Root Bridge';
$string['starter_teachers_reach_the_school_server'] = 'Teachers reach the school server';
$string['starter_the_a_record_of_www_skola_rs_is'] = 'The A record of www.skola.rs is corrected';
$string['starter_the_access_point_uses_wpa2'] = 'The access point uses WPA2';
$string['starter_the_admin_pc_reaches_the_server'] = 'The admin PC reaches the server';
$string['starter_the_cable_is_a_crossover_cable'] = 'The cable is a crossover cable';
$string['starter_the_class_a_pair_talks'] = 'The class A pair talks';
$string['starter_the_class_b_pair_talks'] = 'The class B pair talks';
$string['starter_the_class_c_pair_talks'] = 'The class C pair talks';
$string['starter_the_client_vm_gets_an_address'] = 'The client VM gets an address';
$string['starter_the_client_vm_is_on_the_internal_network'] = 'The client VM is on the internal network lab';
$string['starter_the_ids_of_sw1_is_on'] = 'The IDS of SW1 is on';
$string['starter_the_internal_vms_see_each_other'] = 'The internal VMs see each other';
$string['starter_the_laptop_still_reaches_the_server'] = 'The laptop still reaches the server';
$string['starter_the_name_server_of_skola_rs_keeps_the'] = 'The name server of skola.rs keeps the MX record';
$string['starter_the_outside_does_not_reach_the_inside_network'] = 'The outside does not reach the inside network';
$string['starter_the_outside_opens_the_web_server_in_the'] = 'The outside opens the web server in the DMZ';
$string['starter_the_port_to_the_web_server_is_in'] = 'The port to the web server is in the DMZ';
$string['starter_the_proxy_balances_between_app1_and_app2'] = 'The proxy balances between APP1 and APP2';
$string['starter_the_proxy_blocks_igre_rs'] = 'The proxy blocks igre.rs';
$string['starter_the_service_answers_100_requests_10_at_a'] = 'The service answers 100 requests, 10 at a time';
$string['starter_the_student_pc_gets_a_vlan_10_lease'] = 'The student PC gets a VLAN 10 lease';
$string['starter_the_student_pc_is_blocked_by_the_standard'] = 'The student PC is blocked by the standard ACL';
$string['starter_the_teacher_pc_gets_a_vlan_20_lease'] = 'The teacher PC gets a VLAN 20 lease';
$string['starter_the_user_ana_can_list_the_files'] = 'The user ana can list the files';
$string['starter_the_vm_web_is_bridged'] = 'The VM WEB is bridged';
$string['starter_the_wi_fi_network_is_protected_with_wpa2'] = 'The Wi-Fi network is protected with WPA2';
$string['starter_the_wired_pc2_reaches_the_server_through_ap3'] = 'The wired PC2 reaches the server through AP3';
$string['starter_two_26_subnets_of_192_168_50_0'] = 'Two /26 subnets of 192.168.50.0/24';
$string['starter_virtual_host_blog_skola_rs_with_its_documentroot'] = 'Virtual host blog.skola.rs with its DocumentRoot';
$string['starter_vlan_10_isolated_from_vlan_20'] = 'VLAN 10 isolated from VLAN 20';
$string['starter_vlsm_plan_inside_for_and_hosts'] = 'VLSM plan inside {net:base} for {num:a}, {num:b} and {num:c} hosts';
$string['starter_web1_is_published_on_port_8081'] = 'web1 is published on port 8081';
$string['starter_web2_is_published_on_port_8082'] = 'web2 is published on port 8082';
$string['usecodelabkey'] = 'Use the connection key of CodeLab';
$string['usecodelabkey_desc'] = 'When the runner URL or secret above is empty, use the hosted runner whose connection key is set in the CodeLab plugin for TinyMCE (tiny_codelab). The submitted networks of the students are then sent to that service, and the checks count toward its limits.';
$string['wiz_cables'] = 'Cables';
$string['wiz_devices'] = 'Devices';
$string['wiz_help1'] = 'Build the network students start from. Every change is written to the Starting topology field below.';
$string['wiz_help2'] = 'Tick what students must not move, delete or rewire. You can also right-click a device or cable on the canvas.';
$string['wiz_help3'] = 'The weight of a test sets how much of the grade it carries: the grade is the weight of the passed tests divided by the total weight. Tests are added in the grading tests builder below.';
$string['wiz_load_preset'] = 'Start again from the selected preset';
$string['wiz_no_tests'] = 'No grading tests yet.';
$string['wiz_none'] = 'None.';
$string['wiz_share'] = 'Share of the grade';
$string['wiz_step1'] = 'Starting topology';
$string['wiz_step2'] = 'Locked parts';
$string['wiz_step3'] = 'Points';
$string['wiz_title'] = 'Activity wizard';
$string['wiz_total'] = 'Total weight';
