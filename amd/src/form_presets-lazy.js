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
 * Helper for qtype_netlab editing form: auto-populates starter grading assertions
 * when a teacher switches the base topology preset.
 *
 * @module     qtype_netlab/form_presets-lazy
 * @copyright  2026 Boban Blagojevic
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {get_strings as getStrings} from 'core/str';

/* eslint-disable camelcase, max-len */
// The label of a test is the key of a string of qtype_netlab; it is replaced by the text when the tests are filled in.
const PRESET_TESTS = {
    troubleshooting_lab: [
        {id: 'T1', type: 'interface', device: 'R1', iface: 'g0/1', expectUp: true, weight: 1, label: 'starter_enable_r1_g0_1'},
        {id: 'T2', type: 'ping', src: 'PC1', dst: '192.168.20.10', expectSuccess: true, weight: 2, label: 'starter_pc1_pings_pc2'},
    ],
    troubleshooting_vlan: [
        {id: 'T1', type: 'interface', device: 'SW2', iface: 'g0/1', expectUp: true, weight: 1, label: 'starter_enable_trunk_sw2_g0_1'},
        {id: 'T2', type: 'vlan', device: 'SW2', vlanId: 10, expectPort: 'fa0/1', expectMode: 'access', weight: 1, label: 'starter_assign_sw2_fa0_1_to_vlan_10'},
        {id: 'T3', type: 'ping', src: 'PC1', dst: '10.10.0.2', expectSuccess: true, weight: 2, label: 'starter_pc1_pings_pc2_in_vlan_10'},
    ],
    basic_lan: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '192.168.1.20', expectSuccess: true, weight: 1, label: 'starter_pc1_pings_pc2'},
        {id: 'T2', type: 'ping', src: 'PC1', dst: '192.168.1.30', expectSuccess: true, weight: 1, label: 'starter_pc1_pings_pc3'},
    ],
    static_routing: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '10.0.2.10', expectSuccess: true, weight: 1, label: 'starter_pc1_pings_pc2'},
        {id: 'T2', type: 'traceroute', src: 'PC1', dst: '10.0.2.10', mustPassThrough: ['172.16.0.2'], weight: 1, label: 'starter_route_passes_via_r2'},
    ],
    vlsm_three_subnets: [
        {
            id: 'T1',
            type: 'vlsm',
            parentCidr: '192.168.10.0/24',
            requirements: [
                {device: 'R1', iface: 'g0/0', minHosts: 50},
                {device: 'R2', iface: 'g0/1', minHosts: 20},
                {device: 'R1', iface: 'g0/1', minHosts: 2},
            ],
            weight: 2,
            label: 'starter_non_overlapping_vlsm_allocation_inside_192_168_10',
        },
        {id: 'T2', type: 'ping', src: 'PC1', dst: '192.168.10.70', expectSuccess: true, weight: 1, label: 'starter_pc_a_pings_pc_b'},
    ],
    vlan_trunk_two_switches: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '10.0.10.2', expectSuccess: true, weight: 1, label: 'starter_same_vlan_10_connectivity'},
        {id: 'T2', type: 'ping', src: 'PC1', dst: '10.0.10.3', expectSuccess: false, weight: 1, label: 'starter_vlan_10_isolated_from_vlan_20'},
    ],
    router_on_a_stick: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '10.10.20.10', expectSuccess: true, weight: 2, label: 'starter_inter_vlan_ping_pc1_pc2'},
    ],
    l3_switch_svi: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '192.168.20.10', expectSuccess: true, weight: 2, label: 'starter_svi_inter_vlan_ping'},
    ],
    stp_triangle: [
        {id: 'T1', type: 'stp_root', device: 'SW1', expectRoot: true, weight: 1, label: 'starter_sw1_is_stp_root_bridge'},
        {id: 'T2', type: 'ping', src: 'PC1', dst: '10.0.0.20', expectSuccess: true, weight: 1, label: 'starter_loop_free_l2_connectivity'},
    ],
    ospf_triangle: [
        {id: 'T1', type: 'ospf_neighbor', device: 'R1', expectMinNeighbors: 2, weight: 1, label: 'starter_r1_forms_2_full_ospf_neighbors'},
        {id: 'T2', type: 'traceroute', src: 'PC1', dst: '10.0.3.10', mustPassThrough: ['172.16.12.2'], weight: 2, label: 'starter_ospf_prefers_gigabit_path_via_r2'},
    ],
    nat_pat_isp: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '203.0.113.2', expectSuccess: true, weight: 1, label: 'starter_pc1_reaches_isp'},
        {id: 'T2', type: 'nat_active', device: 'R1', minTranslations: 1, weight: 1, label: 'starter_r1_records_pat_translation'},
    ],
    extended_acl_http: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '10.0.2.50', expectSuccess: true, weight: 1, label: 'starter_icmp_ping_permitted'},
        {id: 'T2', type: 'http', src: 'PC1', host: '10.0.2.50', expectStatus: 0, weight: 2, label: 'starter_http_blocked_by_extended_acl'},
    ],
    dhcp_dns_http_acl: [
        {id: 'T1', type: 'dhcp', client: 'PC1', expectSubnet: '10.0.1.0/24', weight: 1, label: 'starter_pc1_gets_dhcp_lease_via_relay'},
        {id: 'T2', type: 'dns', src: 'PC1', hostname: 'www.tsp.edu.rs', expectValue: '10.0.2.50', weight: 1, label: 'starter_dns_resolves_www_tsp_edu_rs'},
        {id: 'T3', type: 'http', src: 'PC1', host: 'www.tsp.edu.rs', expectStatus: 200, weight: 1, label: 'starter_http_200_ok_from_webserver'},
    ],
    ipv6_dual_stack: [
        {id: 'T1', type: 'ping6', src: 'PC1', dst: '2001:db8:2::10', expectSuccess: true, weight: 2, label: 'starter_ipv6_ping_pc1_pc2'},
    ],
    wifi_wpa2_dhcp: [
        {id: 'T1', type: 'wifi_associated', device: 'LAP1', expectAp: 'AP1', weight: 1, label: 'starter_laptop1_associated_with_wifi_ap'},
        {id: 'T2', type: 'dhcp', client: 'LAP1', expectSubnet: '192.168.50.0/24', weight: 1, label: 'starter_laptop1_gets_dhcp_lease_over_wi_fi'},
        {id: 'T3', type: 'http', src: 'LAP1', host: '192.168.50.10', expectStatus: 200, weight: 1, label: 'starter_laptop1_reaches_web_portal'},
    ],
    hsrp_failover: [
        {id: 'T1', type: 'hsrp_active', device: 'R1', iface: 'g0/0', expectState: 'Active', weight: 1, label: 'starter_r1_is_hsrp_active'},
        {id: 'T2', type: 'ping', src: 'PC1', dst: '10.0.100.50', expectSuccess: true, weight: 2, label: 'starter_pc1_reaches_coresrv_via_vip'},
    ],
    etherchannel_lacp: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '10.5.0.2', expectSuccess: true, weight: 2, label: 'starter_pc1_pings_pc2_across_etherchannel'},
    ],
    port_security_ssh: [
        {id: 'T1', type: 'ssh', src: 'PC1', dst: '10.99.0.1', username: 'admin', password: 'netlab2026', expectSuccess: true, weight: 2, label: 'starter_adminpc_authenticates_via_ssh'},
    ],
    ripv2_chain: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '10.3.0.10', expectSuccess: true, weight: 2, label: 'starter_pc1_pings_pc2_via_ripv2'},
    ],
    ebgp_two_as: [
        {id: 'T1', type: 'bgp_peer', device: 'R1', expectMinPeers: 1, weight: 1, label: 'starter_r1_establishes_ebgp_peer_with_isp'},
        {id: 'T2', type: 'ping', src: 'PC1', dst: '203.0.113.50', expectSuccess: true, weight: 2, label: 'starter_pc_as1_reaches_cloudsrv'},
    ],
    gre_tunnel_isp: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '10.2.0.10', expectSuccess: true, weight: 2, label: 'starter_hq_pc_pings_branch_pc_through_gre_tunnel0'},
    ],
    syslog_tftp_mail_sniffer: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '10.60.0.50', expectSuccess: true, weight: 1, label: 'starter_pc1_reaches_opsserver'},
        {id: 'T2', type: 'sniffer_captured', device: 'SNF', minPackets: 2, weight: 1, label: 'starter_sniffer1_captures_traffic'},
    ],
    eigrp_triangle: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '10.0.3.10', expectSuccess: true, weight: 2, label: 'starter_pc1_pings_pc3_over_eigrp_routes'},
    ],
    standard_acl: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '10.0.2.50', expectSuccess: true, weight: 1, label: 'starter_the_admin_pc_reaches_the_server'},
        {id: 'T2', type: 'ping', src: 'PC2', dst: '10.0.2.50', expectSuccess: false, weight: 1, label: 'starter_the_student_pc_is_blocked_by_the_standard'},
    ],
    static_nat_dmz: [
        {id: 'T1', type: 'http', src: 'EXT', host: '203.0.113.10', expectStatus: 200, weight: 2, label: 'starter_ext_opens_the_web_server_through_static_nat'},
    ],
    cdp_lldp_discovery: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '10.0.0.2', expectSuccess: true, weight: 1, label: 'starter_pc1_reaches_r2_through_both_switches'},
    ],
    ospfv3_ipv6: [
        {id: 'T1', type: 'ping6', src: 'PC1', dst: '2001:db8:2::10', expectSuccess: true, weight: 2, label: 'starter_ipv6_ping_pc1_pc2_over_ospfv3'},
    ],
    inter_vlan_traditional: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '10.10.20.10', expectSuccess: true, weight: 2, label: 'starter_inter_vlan_ping_pc1_pc2'},
    ],
    vrrp_failover: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '10.0.100.50', expectSuccess: true, weight: 2, label: 'starter_pc1_reaches_coresrv_through_the_vrrp_gateway'},
    ],
    capstone_school: [
        {id: 'T1', type: 'dhcp', client: 'STU1', expectSubnet: '10.0.10.0/24', weight: 1, label: 'starter_the_student_pc_gets_a_vlan_10_lease'},
        {id: 'T2', type: 'dhcp', client: 'TEA1', expectSubnet: '10.0.20.0/24', weight: 1, label: 'starter_the_teacher_pc_gets_a_vlan_20_lease'},
        {id: 'T3', type: 'ping', src: 'TEA1', dst: '10.0.30.50', expectSuccess: true, weight: 1, label: 'starter_teachers_reach_the_school_server'},
        {id: 'T4', type: 'ping', src: 'STU1', dst: '203.0.113.2', expectSuccess: true, weight: 1, label: 'starter_students_reach_the_internet_through_pat'},
    ],
    tcp_handshake: [
        {id: 'T1', type: 'http', src: 'PC1', host: '192.168.1.100', expectStatus: 200, weight: 1, label: 'starter_pc1_opens_the_web_page_over_tcp'},
    ],
    udp_dns: [
        {id: 'T1', type: 'dns', src: 'PC1', hostname: 'www.skola.rs', expectValue: '192.168.1.100', weight: 1, label: 'starter_pc1_resolves_the_name_over_udp'},
    ],
    subnet_fixed: [
        {id: 'T1', type: 'vlsm_plan', base: '192.168.50.0/24', fixedPrefix: 26, subnets: [{hosts: 50, devices: ['R1:g0/0', 'PC1']}, {hosts: 50, devices: ['R1:g0/1', 'PC2']}], weight: 2, label: 'starter_two_26_subnets_of_192_168_50_0'},
        {id: 'T2', type: 'ping', src: 'PC1', dst: 'PC2', expectSuccess: true, weight: 1, label: 'starter_pc1_pings_pc2'},
    ],
    subnet_vlsm_personal: [
        {id: 'T1', type: 'vlsm_plan', base: '{net:base/22}', subnets: [{hosts: '{num:a:130-250}', devices: ['R1:g0/0', 'PC1']}, {hosts: '{num:b:70-120}', devices: ['R1:g0/1', 'PC2']}, {hosts: '{num:c:20-60}', devices: ['R1:g0/2', 'PC3']}], weight: 3, label: 'starter_vlsm_plan_inside_for_and_hosts'},
        {id: 'T2', type: 'ping', src: 'PC1', dst: 'PC3', expectSuccess: true, weight: 1, label: 'starter_pc1_pings_pc3'},
    ],
    ipv4_classes: [
        {id: 'T1', type: 'ip_class', device: 'PC-A1', ipClass: 'A', scope: 'private', mask: '255.0.0.0', weight: 1, label: 'starter_pc_a1_has_a_private_class_a_address'},
        {id: 'T2', type: 'ping', src: 'PC-A1', dst: 'PC-A2', expectSuccess: true, weight: 1, label: 'starter_the_class_a_pair_talks'},
        {id: 'T3', type: 'ip_class', device: 'PC-B1', ipClass: 'B', scope: 'private', mask: '255.255.0.0', weight: 1, label: 'starter_pc_b1_has_a_private_class_b_address'},
        {id: 'T4', type: 'ping', src: 'PC-B1', dst: 'PC-B2', expectSuccess: true, weight: 1, label: 'starter_the_class_b_pair_talks'},
        {id: 'T5', type: 'ip_class', device: 'PC-C1', ipClass: 'C', scope: 'private', mask: '255.255.255.0', weight: 1, label: 'starter_pc_c1_has_a_private_class_c_address'},
        {id: 'T6', type: 'ping', src: 'PC-C1', dst: 'PC-C2', expectSuccess: true, weight: 1, label: 'starter_the_class_c_pair_talks'},
    ],
    public_private_nat: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '203.0.113.2', expectSuccess: true, weight: 2, label: 'starter_pc1_reaches_the_isp_through_pat'},
        {id: 'T2', type: 'nat_config', device: 'R1', expectOverload: true, weight: 1, label: 'starter_pat_is_configured_on_r1'},
    ],
    cable_straight: [
        {id: 'T1', type: 'cable_wiring', from: 'PC1', to: 'SW1', expect: 'straight', standard: 'T568B', weight: 2, label: 'starter_pc1_cable_is_straight_through_t568b'},
        {id: 'T2', type: 'ping', src: 'PC1', dst: '192.168.1.11', expectSuccess: true, weight: 1, label: 'starter_pc1_pings_pc2'},
    ],
    cable_crossover: [
        {id: 'T1', type: 'cable_wiring', from: 'PC1', to: 'PC2', expect: 'crossover', weight: 2, label: 'starter_the_cable_is_a_crossover_cable'},
        {id: 'T2', type: 'ping', src: 'PC1', dst: '192.168.1.11', expectSuccess: true, weight: 1, label: 'starter_pc1_pings_pc2'},
    ],
    cable_troubleshoot: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '192.168.1.11', expectSuccess: true, weight: 1, label: 'starter_pc1_pings_pc2'},
        {id: 'T2', type: 'ping', src: 'PC1', dst: '192.168.1.12', expectSuccess: true, weight: 1, label: 'starter_pc1_pings_pc3'},
    ],
    cable_choice: [
        {id: 'T1', type: 'cable_media', from: 'SW1', to: 'SW2', category: 'fiber_mm,fiber_sm', weight: 2, label: 'starter_optical_fiber_between_the_buildings'},
        {id: 'T2', type: 'cable_media', from: 'PC2', to: 'SW2', category: 'stp,fiber_mm,fiber_sm', weight: 1, label: 'starter_a_shielded_or_optical_cable_next_to_the'},
        {id: 'T3', type: 'ping', src: 'PC1', dst: '192.168.1.11', expectSuccess: true, weight: 1, label: 'starter_pc1_pings_pc2'},
    ],
    topology_bus: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '192.168.1.12', expectSuccess: true, weight: 1, label: 'starter_pc1_pings_pc3'},
    ],
    topology_ring: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '192.168.1.12', expectSuccess: true, weight: 1, label: 'starter_pc1_pings_pc3'},
    ],
    topology_star: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '192.168.1.12', expectSuccess: true, weight: 1, label: 'starter_pc1_pings_pc3'},
    ],
    topology_extended_star: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '192.168.1.12', expectSuccess: true, weight: 1, label: 'starter_pc1_pings_pc3'},
    ],
    topology_mesh: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '192.168.1.12', expectSuccess: true, weight: 1, label: 'starter_pc1_pings_pc3'},
    ],
    dns_hierarchy: [
        {id: 'T1', type: 'dns', src: 'PC1', hostname: 'www.skola.rs', expectValue: '192.168.1.80', weight: 2, label: 'starter_pc1_resolves_www_skola_rs_through_the_resolver'},
        {id: 'T2', type: 'dns_record', server: 'NS-SKOLA', name: 'skola.rs', recordType: 'MX', value: 'mail.skola.rs', weight: 1, label: 'starter_the_name_server_of_skola_rs_keeps_the'},
    ],
    dns_mail_mx: [
        {id: 'T1', type: 'dns_record', server: 'SRV', name: 'skola.rs', recordType: 'MX', value: 'mail.skola.rs', weight: 2, label: 'starter_mx_record_of_skola_rs_points_to_mail'},
        {id: 'T2', type: 'dns', src: 'PC1', hostname: 'mail.skola.rs', expectValue: '192.168.1.100', weight: 1, label: 'starter_pc1_resolves_mail_skola_rs'},
    ],
    troubleshooting_dns: [
        {id: 'T1', type: 'dns_record', server: 'SRV', name: 'www.skola.rs', recordType: 'A', value: '192.168.1.100', weight: 2, label: 'starter_the_a_record_of_www_skola_rs_is'},
        {id: 'T2', type: 'http', src: 'PC1', host: 'www.skola.rs', expectStatus: 200, weight: 1, label: 'starter_pc1_opens_www_skola_rs'},
    ],
    dhcp_dora: [
        {id: 'T1', type: 'dhcp_reservation', server: 'SRV', ip: '192.168.1.200', mac: '02:00:5e:aa:bb:02', weight: 2, label: 'starter_192_168_1_200_is_reserved_for_pc2'},
        {id: 'T2', type: 'dhcp', client: 'PC1', expectSubnet: '192.168.1.0/24', weight: 1, label: 'starter_pc1_gets_an_address'},
    ],
    troubleshooting_dhcp: [
        {id: 'T1', type: 'dhcp', client: 'PC1', expectSubnet: '192.168.1.0/24', weight: 1, label: 'starter_pc1_gets_an_address'},
        {id: 'T2', type: 'dhcp', client: 'PC2', expectSubnet: '192.168.1.0/24', weight: 1, label: 'starter_pc2_gets_an_address'},
        {id: 'T3', type: 'ping', src: 'PC1', dst: '10.0.0.2', expectSuccess: true, weight: 1, label: 'starter_pc1_reaches_the_server_behind_the_router'},
    ],
    http_vhosts: [
        {id: 'T1', type: 'http_vhost', server: 'SRV', host: 'blog.skola.rs', documentRoot: '/var/www/blog', weight: 2, label: 'starter_virtual_host_blog_skola_rs_with_its_documentroot'},
        {id: 'T2', type: 'http', src: 'PC1', host: 'blog.skola.rs', expectStatus: 200, weight: 1, label: 'starter_pc1_opens_blog_skola_rs'},
    ],
    reverse_proxy: [
        {id: 'T1', type: 'proxy_pass', server: 'PROXY', upstream: '192.168.1.101,192.168.1.102', weight: 2, label: 'starter_the_proxy_balances_between_app1_and_app2'},
        {id: 'T2', type: 'http', src: 'PC1', host: '192.168.1.100', expectStatus: 200, weight: 1, label: 'starter_pc1_gets_a_page_through_the_proxy'},
    ],
    http_load_test: [
        {id: 'T1', type: 'load_test', src: 'PC1', url: 'http://192.168.1.100/', requests: 100, concurrency: 10, minRps: 30, weight: 1, label: 'starter_the_service_answers_100_requests_10_at_a'},
    ],
    file_service_ftp: [
        {id: 'T1', type: 'ftp_file', server: 'SRV', filename: 'domaci.txt', weight: 2, label: 'starter_domaci_txt_is_uploaded_to_the_ftp_server'},
        {id: 'T2', type: 'ftp', src: 'PC1', dst: '192.168.1.100', command: 'ls', username: 'ana', password: 'tajna123', weight: 1, label: 'starter_the_user_ana_can_list_the_files'},
    ],
    email_imap: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '192.168.1.100', expectSuccess: true, weight: 1, label: 'starter_pc1_reaches_the_mail_server'},
    ],
    vm_network_modes: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '192.168.1.30', expectSuccess: true, weight: 1, label: 'starter_pc1_sees_the_bridged_vm'},
        {id: 'T2', type: 'ping', src: 'PC1', dst: '10.0.2.15', expectSuccess: false, weight: 1, label: 'starter_pc1_does_not_see_the_vm_behind_nat'},
        {id: 'T3', type: 'ping', src: 'VM-IN1', dst: '172.16.0.2', expectSuccess: true, weight: 1, label: 'starter_the_internal_vms_see_each_other'},
    ],
    vm_bridged_service: [
        {id: 'T1', type: 'vm_network', vm: 'WEB', mode: 'bridged', weight: 1, label: 'starter_the_vm_web_is_bridged'},
        {id: 'T2', type: 'http', src: 'PC1', host: '192.168.1.30', expectStatus: 200, weight: 2, label: 'starter_pc1_opens_the_web_server_of_the_vm'},
    ],
    vm_nat_forward: [
        {id: 'T1', type: 'vm_forward', vm: 'WEB', hostPort: 8080, port: 80, weight: 1, label: 'starter_port_8080_of_the_host_leads_to_port'},
        {id: 'T2', type: 'http', src: 'PC1', host: '192.168.1.20:8080', expectStatus: 200, weight: 2, label: 'starter_pc1_opens_the_web_server_through_the_host'},
    ],
    vm_internal_lab: [
        {id: 'T1', type: 'vm_network', vm: 'KLIJENT', mode: 'internal', network: 'lab', weight: 1, label: 'starter_the_client_vm_is_on_the_internal_network'},
        {id: 'T2', type: 'dhcp', client: 'KLIJENT', expectSubnet: '172.16.0.0/24', weight: 2, label: 'starter_the_client_vm_gets_an_address'},
    ],
    vm_vs_container: [
        {id: 'T1', type: 'vm_forward', vm: 'WEB1', hostPort: 8081, port: 80, weight: 1, label: 'starter_web1_is_published_on_port_8081'},
        {id: 'T2', type: 'vm_forward', vm: 'WEB2', hostPort: 8082, port: 80, weight: 1, label: 'starter_web2_is_published_on_port_8082'},
        {id: 'T3', type: 'http', src: 'PC1', host: '192.168.1.20:8082', expectStatus: 200, weight: 1, label: 'starter_pc1_opens_web2_through_the_host'},
    ],
    firewall_dmz: [
        {id: 'T1', type: 'http', src: 'OUT', host: '172.16.0.10', expectStatus: 200, weight: 2, label: 'starter_the_outside_opens_the_web_server_in_the'},
        {id: 'T2', type: 'ping', src: 'OUT', dst: '192.168.1.10', expectSuccess: false, weight: 1, label: 'starter_the_outside_does_not_reach_the_inside_network'},
        {id: 'T3', type: 'port_zone', device: 'FW', iface: 'g0/2', zone: 'dmz', weight: 1, label: 'starter_the_port_to_the_web_server_is_in'},
    ],
    port_scan_ids: [
        {id: 'T1', type: 'ids_enabled', device: 'SW1', weight: 1, label: 'starter_the_ids_of_sw1_is_on'},
        {id: 'T2', type: 'port_scan', attacker: 'KALI', target: '192.168.1.20', ids: 'SW1', expectDetected: true, weight: 1, label: 'starter_a_scan_of_the_server_is_detected'},
    ],
    arp_mitm: [
        {id: 'T1', type: 'arp_inspection', device: 'SW1', weight: 1, label: 'starter_arp_inspection_is_on'},
        {id: 'T2', type: 'arp_attack', attacker: 'KALI', victim: '192.168.1.10', gateway: '192.168.1.1', expectSuccess: false, weight: 2, label: 'starter_arp_spoofing_of_pc1_fails'},
        {id: 'T3', type: 'ping', src: 'PC1', dst: '192.168.1.1', expectSuccess: true, weight: 1, label: 'starter_pc1_still_reaches_the_gateway'},
    ],
    dhcp_snooping: [
        {id: 'T1', type: 'dhcp_snooping', device: 'SW1', trustedPort: 'FastEthernet0/3', weight: 2, label: 'starter_snooping_trusts_only_the_port_of_the_real'},
        {id: 'T2', type: 'dhcp', client: 'PC1', expectSubnet: '192.168.1.0/24', weight: 1, label: 'starter_pc1_gets_an_address'},
    ],
    proxy_filter: [
        {id: 'T1', type: 'proxy_block', server: 'PROXY', domain: 'www.igre.rs', weight: 2, label: 'starter_the_proxy_blocks_igre_rs'},
        {id: 'T2', type: 'http', src: 'PC1', host: 'www.skola.rs', expectStatus: 200, weight: 1, label: 'starter_pc1_opens_the_school_site'},
    ],
    wifi_hardening: [
        {id: 'T1', type: 'wifi_security', device: 'AP', security: 'wpa2', weight: 2, label: 'starter_the_access_point_uses_wpa2'},
        {id: 'T2', type: 'ping', src: 'LAP', dst: '192.168.1.20', expectSuccess: true, weight: 1, label: 'starter_the_laptop_still_reaches_the_server'},
    ],
    connect_two_lans: [
        {id: 'T1', type: 'interface', device: 'R1', iface: 'g0/0', expectUp: true, expectIp: '192.168.10.1', weight: 1, label: 'starter_r1_g0_0_is_up_with_192_168'},
        {id: 'T2', type: 'interface', device: 'R1', iface: 'g0/1', expectUp: true, expectIp: '192.168.20.1', weight: 1, label: 'starter_r1_g0_1_is_up_with_192_168'},
        {id: 'T3', type: 'ping', src: 'PC-A', dst: '192.168.20.10', expectSuccess: true, weight: 2, label: 'starter_pc_a_pings_pc_b'},
    ],
    ap_modes: [
        {id: 'T1', type: 'wifi_associated', device: 'LAP', expectAp: 'AP2', weight: 1, label: 'starter_lap_uses_the_repeater_ap2'},
        {id: 'T2', type: 'ping', src: 'PC2', dst: '192.168.1.20', expectSuccess: true, weight: 2, label: 'starter_the_wired_pc2_reaches_the_server_through_ap3'},
    ],
    capstone_cafe: [
        {id: 'T1', type: 'dhcp', client: 'PC1', expectSubnet: '192.168.50.0/24', weight: 1, label: 'starter_pc1_gets_an_address'},
        {id: 'T2', type: 'nat_config', device: 'R1', expectOverload: true, expectInside: 'g0/0', expectOutside: 'g0/1', weight: 1, label: 'starter_r1_translates_the_addresses_of_the_cafe'},
        {id: 'T3', type: 'wifi_security', device: 'AP', security: 'wpa2', weight: 1, label: 'starter_the_wi_fi_network_is_protected_with_wpa2'},
        {id: 'T4', type: 'dhcp', client: 'LAP', expectSubnet: '192.168.50.0/24', weight: 1, label: 'starter_lap_gets_an_address_over_wi_fi'},
        {id: 'T5', type: 'ping', src: 'PC1', dst: '203.0.113.2', expectSuccess: true, weight: 2, label: 'starter_pc1_reaches_the_provider'},
    ],
};

/**
 * Bind preset dropdown to auto-fill starter grading tests when changed.
 */
export function init() {
    const presetSel = document.getElementById('id_preset');
    const testsArea = document.getElementById('id_gradingtests');
    if (!presetSel || !testsArea) {
        return;
    }
    presetSel.addEventListener('change', async() => {
        const sample = PRESET_TESTS[presetSel.value];
        if (sample) {
            const texts = await getStrings(sample.map((test) => ({key: test.label, component: 'qtype_netlab'})));
            const tests = sample.map((test, i) => ({...test, label: texts[i]}));
            testsArea.value = JSON.stringify(tests, null, 2);
            testsArea.dispatchEvent(new Event('change'));
        }
    });
}
