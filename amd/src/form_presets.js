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
 * @module     qtype_netlab/form_presets
 * @copyright  2026 Boban Blagojevic
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/* eslint-disable camelcase, max-len */
const PRESET_TESTS = {
    troubleshooting_lab: [
        {id: 'T1', type: 'interface', device: 'R1', iface: 'g0/1', expectUp: true, weight: 1, label: 'Enable R1 g0/1'},
        {id: 'T2', type: 'ping', src: 'PC1', dst: '192.168.20.10', expectSuccess: true, weight: 2, label: 'PC1 pings PC2'},
    ],
    troubleshooting_vlan: [
        {id: 'T1', type: 'interface', device: 'SW2', iface: 'g0/1', expectUp: true, weight: 1, label: 'Enable trunk SW2 g0/1'},
        {id: 'T2', type: 'vlan', device: 'SW2', vlanId: 10, expectPort: 'fa0/1', expectMode: 'access', weight: 1, label: 'Assign SW2 fa0/1 to VLAN 10'},
        {id: 'T3', type: 'ping', src: 'PC1', dst: '10.10.0.2', expectSuccess: true, weight: 2, label: 'PC1 pings PC2 in VLAN 10'},
    ],
    basic_lan: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '192.168.1.20', expectSuccess: true, weight: 1, label: 'PC1 pings PC2'},
        {id: 'T2', type: 'ping', src: 'PC1', dst: '192.168.1.30', expectSuccess: true, weight: 1, label: 'PC1 pings PC3'},
    ],
    static_routing: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '10.0.2.10', expectSuccess: true, weight: 1, label: 'PC1 pings PC2'},
        {id: 'T2', type: 'traceroute', src: 'PC1', dst: '10.0.2.10', mustPassThrough: ['172.16.0.2'], weight: 1, label: 'Route passes via R2'},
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
            label: 'Non-overlapping VLSM allocation inside 192.168.10.0/24',
        },
        {id: 'T2', type: 'ping', src: 'PC1', dst: '192.168.10.70', expectSuccess: true, weight: 1, label: 'PC-A pings PC-B'},
    ],
    vlan_trunk_two_switches: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '10.0.10.2', expectSuccess: true, weight: 1, label: 'Same VLAN (10) connectivity'},
        {id: 'T2', type: 'ping', src: 'PC1', dst: '10.0.10.3', expectSuccess: false, weight: 1, label: 'VLAN 10 isolated from VLAN 20'},
    ],
    router_on_a_stick: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '10.10.20.10', expectSuccess: true, weight: 2, label: 'Inter-VLAN ping PC1 -> PC2'},
    ],
    l3_switch_svi: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '192.168.20.10', expectSuccess: true, weight: 2, label: 'SVI Inter-VLAN ping'},
    ],
    stp_triangle: [
        {id: 'T1', type: 'stp_root', device: 'SW1', expectRoot: true, weight: 1, label: 'SW1 is STP Root Bridge'},
        {id: 'T2', type: 'ping', src: 'PC1', dst: '10.0.0.20', expectSuccess: true, weight: 1, label: 'Loop-free L2 connectivity'},
    ],
    ospf_triangle: [
        {id: 'T1', type: 'ospf_neighbor', device: 'R1', expectMinNeighbors: 2, weight: 1, label: 'R1 forms 2 FULL OSPF neighbors'},
        {id: 'T2', type: 'traceroute', src: 'PC1', dst: '10.0.3.10', mustPassThrough: ['172.16.12.2'], weight: 2, label: 'OSPF prefers Gigabit path via R2'},
    ],
    nat_pat_isp: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '203.0.113.2', expectSuccess: true, weight: 1, label: 'PC1 reaches ISP'},
        {id: 'T2', type: 'nat_active', device: 'R1', minTranslations: 1, weight: 1, label: 'R1 records PAT translation'},
    ],
    extended_acl_http: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '10.0.2.50', expectSuccess: true, weight: 1, label: 'ICMP ping permitted'},
        {id: 'T2', type: 'http', src: 'PC1', host: '10.0.2.50', expectStatus: 0, weight: 2, label: 'HTTP blocked by Extended ACL'},
    ],
    dhcp_dns_http_acl: [
        {id: 'T1', type: 'dhcp', client: 'PC1', expectSubnet: '10.0.1.0/24', weight: 1, label: 'PC1 gets DHCP lease via Relay'},
        {id: 'T2', type: 'dns', src: 'PC1', hostname: 'www.tsp.edu.rs', expectValue: '10.0.2.50', weight: 1, label: 'DNS resolves www.tsp.edu.rs'},
        {id: 'T3', type: 'http', src: 'PC1', host: 'www.tsp.edu.rs', expectStatus: 200, weight: 1, label: 'HTTP 200 OK from WebServer'},
    ],
    ipv6_dual_stack: [
        {id: 'T1', type: 'ping6', src: 'PC1', dst: '2001:db8:2::10', expectSuccess: true, weight: 2, label: 'IPv6 ping PC1 -> PC2'},
    ],
    wifi_wpa2_dhcp: [
        {id: 'T1', type: 'wifi_associated', device: 'LAP1', expectAp: 'AP1', weight: 1, label: 'Laptop1 associated with WiFi-AP'},
        {id: 'T2', type: 'dhcp', client: 'LAP1', expectSubnet: '192.168.50.0/24', weight: 1, label: 'Laptop1 gets DHCP lease over Wi-Fi'},
        {id: 'T3', type: 'http', src: 'LAP1', host: '192.168.50.10', expectStatus: 200, weight: 1, label: 'Laptop1 reaches Web portal'},
    ],
    hsrp_failover: [
        {id: 'T1', type: 'hsrp_active', device: 'R1', iface: 'g0/0', expectState: 'Active', weight: 1, label: 'R1 is HSRP Active'},
        {id: 'T2', type: 'ping', src: 'PC1', dst: '10.0.100.50', expectSuccess: true, weight: 2, label: 'PC1 reaches CoreSrv via VIP'},
    ],
    etherchannel_lacp: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '10.5.0.2', expectSuccess: true, weight: 2, label: 'PC1 pings PC2 across EtherChannel'},
    ],
    port_security_ssh: [
        {id: 'T1', type: 'ssh', src: 'PC1', dst: '10.99.0.1', username: 'admin', password: 'netlab2026', expectSuccess: true, weight: 2, label: 'AdminPC authenticates via SSH'},
    ],
    ripv2_chain: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '10.3.0.10', expectSuccess: true, weight: 2, label: 'PC1 pings PC2 via RIPv2'},
    ],
    ebgp_two_as: [
        {id: 'T1', type: 'bgp_peer', device: 'R1', expectMinPeers: 1, weight: 1, label: 'R1 establishes eBGP peer with ISP'},
        {id: 'T2', type: 'ping', src: 'PC1', dst: '203.0.113.50', expectSuccess: true, weight: 2, label: 'PC-AS1 reaches CloudSrv'},
    ],
    gre_tunnel_isp: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '10.2.0.10', expectSuccess: true, weight: 2, label: 'HQ-PC pings Branch-PC through GRE Tunnel0'},
    ],
    syslog_tftp_mail_sniffer: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '10.60.0.50', expectSuccess: true, weight: 1, label: 'PC1 reaches OpsServer'},
        {id: 'T2', type: 'sniffer_captured', device: 'SNF', minPackets: 2, weight: 1, label: 'Sniffer1 captures traffic'},
    ],
    eigrp_triangle: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '10.0.3.10', expectSuccess: true, weight: 2, label: 'PC1 pings PC3 over EIGRP routes'},
    ],
    standard_acl: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '10.0.2.50', expectSuccess: true, weight: 1, label: 'The admin PC reaches the server'},
        {id: 'T2', type: 'ping', src: 'PC2', dst: '10.0.2.50', expectSuccess: false, weight: 1, label: 'The student PC is blocked by the standard ACL'},
    ],
    static_nat_dmz: [
        {id: 'T1', type: 'http', src: 'EXT', host: '203.0.113.10', expectStatus: 200, weight: 2, label: 'EXT opens the web server through static NAT'},
    ],
    cdp_lldp_discovery: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '10.0.0.2', expectSuccess: true, weight: 1, label: 'PC1 reaches R2 through both switches'},
    ],
    ospfv3_ipv6: [
        {id: 'T1', type: 'ping6', src: 'PC1', dst: '2001:db8:2::10', expectSuccess: true, weight: 2, label: 'IPv6 ping PC1 -> PC2 over OSPFv3'},
    ],
    inter_vlan_traditional: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '10.10.20.10', expectSuccess: true, weight: 2, label: 'Inter-VLAN ping PC1 -> PC2'},
    ],
    vrrp_failover: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '10.0.100.50', expectSuccess: true, weight: 2, label: 'PC1 reaches CoreSrv through the VRRP gateway'},
    ],
    capstone_school: [
        {id: 'T1', type: 'dhcp', client: 'STU1', expectSubnet: '10.0.10.0/24', weight: 1, label: 'The student PC gets a VLAN 10 lease'},
        {id: 'T2', type: 'dhcp', client: 'TEA1', expectSubnet: '10.0.20.0/24', weight: 1, label: 'The teacher PC gets a VLAN 20 lease'},
        {id: 'T3', type: 'ping', src: 'TEA1', dst: '10.0.30.50', expectSuccess: true, weight: 1, label: 'Teachers reach the school server'},
        {id: 'T4', type: 'ping', src: 'STU1', dst: '203.0.113.2', expectSuccess: true, weight: 1, label: 'Students reach the Internet through PAT'},
    ],
    tcp_handshake: [
        {id: 'T1', type: 'http', src: 'PC1', host: '192.168.1.100', expectStatus: 200, weight: 1, label: 'PC1 opens the web page over TCP'},
    ],
    udp_dns: [
        {id: 'T1', type: 'dns', src: 'PC1', hostname: 'www.skola.rs', expectValue: '192.168.1.100', weight: 1, label: 'PC1 resolves the name over UDP'},
    ],
    subnet_fixed: [
        {id: 'T1', type: 'vlsm_plan', base: '192.168.50.0/24', fixedPrefix: 26, subnets: [{hosts: 50, devices: ['R1:g0/0', 'PC1']}, {hosts: 50, devices: ['R1:g0/1', 'PC2']}], weight: 2, label: 'Two /26 subnets of 192.168.50.0/24'},
        {id: 'T2', type: 'ping', src: 'PC1', dst: 'PC2', expectSuccess: true, weight: 1, label: 'PC1 pings PC2'},
    ],
    subnet_vlsm_personal: [
        {id: 'T1', type: 'vlsm_plan', base: '{net:base/22}', subnets: [{hosts: '{num:a:130-250}', devices: ['R1:g0/0', 'PC1']}, {hosts: '{num:b:70-120}', devices: ['R1:g0/1', 'PC2']}, {hosts: '{num:c:20-60}', devices: ['R1:g0/2', 'PC3']}], weight: 3, label: 'VLSM plan inside {net:base} for {num:a}, {num:b} and {num:c} hosts'},
        {id: 'T2', type: 'ping', src: 'PC1', dst: 'PC3', expectSuccess: true, weight: 1, label: 'PC1 pings PC3'},
    ],
    ipv4_classes: [
        {id: 'T1', type: 'ip_class', device: 'PC-A1', ipClass: 'A', scope: 'private', mask: '255.0.0.0', weight: 1, label: 'PC-A1 has a private class A address'},
        {id: 'T2', type: 'ping', src: 'PC-A1', dst: 'PC-A2', expectSuccess: true, weight: 1, label: 'The class A pair talks'},
        {id: 'T3', type: 'ip_class', device: 'PC-B1', ipClass: 'B', scope: 'private', mask: '255.255.0.0', weight: 1, label: 'PC-B1 has a private class B address'},
        {id: 'T4', type: 'ping', src: 'PC-B1', dst: 'PC-B2', expectSuccess: true, weight: 1, label: 'The class B pair talks'},
        {id: 'T5', type: 'ip_class', device: 'PC-C1', ipClass: 'C', scope: 'private', mask: '255.255.255.0', weight: 1, label: 'PC-C1 has a private class C address'},
        {id: 'T6', type: 'ping', src: 'PC-C1', dst: 'PC-C2', expectSuccess: true, weight: 1, label: 'The class C pair talks'},
    ],
    public_private_nat: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '203.0.113.2', expectSuccess: true, weight: 2, label: 'PC1 reaches the ISP through PAT'},
        {id: 'T2', type: 'nat_config', device: 'R1', expectOverload: true, weight: 1, label: 'PAT is configured on R1'},
    ],
    cable_straight: [
        {id: 'T1', type: 'cable_wiring', from: 'PC1', to: 'SW1', expect: 'straight', standard: 'T568B', weight: 2, label: 'PC1 cable is straight-through T568B'},
        {id: 'T2', type: 'ping', src: 'PC1', dst: '192.168.1.11', expectSuccess: true, weight: 1, label: 'PC1 pings PC2'},
    ],
    cable_crossover: [
        {id: 'T1', type: 'cable_wiring', from: 'PC1', to: 'PC2', expect: 'crossover', weight: 2, label: 'The cable is a crossover cable'},
        {id: 'T2', type: 'ping', src: 'PC1', dst: '192.168.1.11', expectSuccess: true, weight: 1, label: 'PC1 pings PC2'},
    ],
    cable_troubleshoot: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '192.168.1.11', expectSuccess: true, weight: 1, label: 'PC1 pings PC2'},
        {id: 'T2', type: 'ping', src: 'PC1', dst: '192.168.1.12', expectSuccess: true, weight: 1, label: 'PC1 pings PC3'},
    ],
    cable_choice: [
        {id: 'T1', type: 'cable_media', from: 'SW1', to: 'SW2', category: 'fiber_mm,fiber_sm', weight: 2, label: 'Optical fiber between the buildings'},
        {id: 'T2', type: 'cable_media', from: 'PC2', to: 'SW2', category: 'stp,fiber_mm,fiber_sm', weight: 1, label: 'A shielded or optical cable next to the motors'},
        {id: 'T3', type: 'ping', src: 'PC1', dst: '192.168.1.11', expectSuccess: true, weight: 1, label: 'PC1 pings PC2'},
    ],
    topology_bus: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '192.168.1.12', expectSuccess: true, weight: 1, label: 'PC1 pings PC3'},
    ],
    topology_ring: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '192.168.1.12', expectSuccess: true, weight: 1, label: 'PC1 pings PC3'},
    ],
    topology_star: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '192.168.1.12', expectSuccess: true, weight: 1, label: 'PC1 pings PC3'},
    ],
    topology_extended_star: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '192.168.1.12', expectSuccess: true, weight: 1, label: 'PC1 pings PC3'},
    ],
    topology_mesh: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '192.168.1.12', expectSuccess: true, weight: 1, label: 'PC1 pings PC3'},
    ],
    dns_hierarchy: [
        {id: 'T1', type: 'dns', src: 'PC1', hostname: 'www.skola.rs', expectValue: '192.168.1.80', weight: 2, label: 'PC1 resolves www.skola.rs through the resolver'},
        {id: 'T2', type: 'dns_record', server: 'NS-SKOLA', name: 'skola.rs', recordType: 'MX', value: 'mail.skola.rs', weight: 1, label: 'The name server of skola.rs keeps the MX record'},
    ],
    dns_mail_mx: [
        {id: 'T1', type: 'dns_record', server: 'SRV', name: 'skola.rs', recordType: 'MX', value: 'mail.skola.rs', weight: 2, label: 'MX record of skola.rs points to mail.skola.rs'},
        {id: 'T2', type: 'dns', src: 'PC1', hostname: 'mail.skola.rs', expectValue: '192.168.1.100', weight: 1, label: 'PC1 resolves mail.skola.rs'},
    ],
    troubleshooting_dns: [
        {id: 'T1', type: 'dns_record', server: 'SRV', name: 'www.skola.rs', recordType: 'A', value: '192.168.1.100', weight: 2, label: 'The A record of www.skola.rs is corrected'},
        {id: 'T2', type: 'http', src: 'PC1', host: 'www.skola.rs', expectStatus: 200, weight: 1, label: 'PC1 opens www.skola.rs'},
    ],
    dhcp_dora: [
        {id: 'T1', type: 'dhcp_reservation', server: 'SRV', ip: '192.168.1.200', mac: '02:00:5e:aa:bb:02', weight: 2, label: '192.168.1.200 is reserved for PC2'},
        {id: 'T2', type: 'dhcp', client: 'PC1', expectSubnet: '192.168.1.0/24', weight: 1, label: 'PC1 gets an address'},
    ],
    troubleshooting_dhcp: [
        {id: 'T1', type: 'dhcp', client: 'PC1', expectSubnet: '192.168.1.0/24', weight: 1, label: 'PC1 gets an address'},
        {id: 'T2', type: 'dhcp', client: 'PC2', expectSubnet: '192.168.1.0/24', weight: 1, label: 'PC2 gets an address'},
        {id: 'T3', type: 'ping', src: 'PC1', dst: '10.0.0.2', expectSuccess: true, weight: 1, label: 'PC1 reaches the server behind the router'},
    ],
    http_vhosts: [
        {id: 'T1', type: 'http_vhost', server: 'SRV', host: 'blog.skola.rs', documentRoot: '/var/www/blog', weight: 2, label: 'Virtual host blog.skola.rs with its DocumentRoot'},
        {id: 'T2', type: 'http', src: 'PC1', host: 'blog.skola.rs', expectStatus: 200, weight: 1, label: 'PC1 opens blog.skola.rs'},
    ],
    reverse_proxy: [
        {id: 'T1', type: 'proxy_pass', server: 'PROXY', upstream: '192.168.1.101,192.168.1.102', weight: 2, label: 'The proxy balances between APP1 and APP2'},
        {id: 'T2', type: 'http', src: 'PC1', host: '192.168.1.100', expectStatus: 200, weight: 1, label: 'PC1 gets a page through the proxy'},
    ],
    http_load_test: [
        {id: 'T1', type: 'load_test', src: 'PC1', url: 'http://192.168.1.100/', requests: 100, concurrency: 10, minRps: 30, weight: 1, label: 'The service answers 100 requests, 10 at a time'},
    ],
    file_service_ftp: [
        {id: 'T1', type: 'ftp_file', server: 'SRV', filename: 'domaci.txt', weight: 2, label: 'domaci.txt is uploaded to the FTP server'},
        {id: 'T2', type: 'ftp', src: 'PC1', dst: '192.168.1.100', command: 'ls', username: 'ana', password: 'tajna123', weight: 1, label: 'The user ana can list the files'},
    ],
    email_imap: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '192.168.1.100', expectSuccess: true, weight: 1, label: 'PC1 reaches the mail server'},
    ],
    vm_network_modes: [
        {id: 'T1', type: 'ping', src: 'PC1', dst: '192.168.1.30', expectSuccess: true, weight: 1, label: 'PC1 sees the bridged VM'},
        {id: 'T2', type: 'ping', src: 'PC1', dst: '10.0.2.15', expectSuccess: false, weight: 1, label: 'PC1 does not see the VM behind NAT'},
        {id: 'T3', type: 'ping', src: 'VM-IN1', dst: '172.16.0.2', expectSuccess: true, weight: 1, label: 'The internal VMs see each other'},
    ],
    vm_bridged_service: [
        {id: 'T1', type: 'vm_network', vm: 'WEB', mode: 'bridged', weight: 1, label: 'The VM WEB is bridged'},
        {id: 'T2', type: 'http', src: 'PC1', host: '192.168.1.30', expectStatus: 200, weight: 2, label: 'PC1 opens the web server of the VM'},
    ],
    vm_nat_forward: [
        {id: 'T1', type: 'vm_forward', vm: 'WEB', hostPort: 8080, port: 80, weight: 1, label: 'Port 8080 of the host leads to port 80 of WEB'},
        {id: 'T2', type: 'http', src: 'PC1', host: '192.168.1.20:8080', expectStatus: 200, weight: 2, label: 'PC1 opens the web server through the host'},
    ],
    vm_internal_lab: [
        {id: 'T1', type: 'vm_network', vm: 'KLIJENT', mode: 'internal', network: 'lab', weight: 1, label: 'The client VM is on the internal network lab'},
        {id: 'T2', type: 'dhcp', client: 'KLIJENT', expectSubnet: '172.16.0.0/24', weight: 2, label: 'The client VM gets an address'},
    ],
    vm_vs_container: [
        {id: 'T1', type: 'vm_forward', vm: 'WEB1', hostPort: 8081, port: 80, weight: 1, label: 'web1 is published on port 8081'},
        {id: 'T2', type: 'vm_forward', vm: 'WEB2', hostPort: 8082, port: 80, weight: 1, label: 'web2 is published on port 8082'},
        {id: 'T3', type: 'http', src: 'PC1', host: '192.168.1.20:8082', expectStatus: 200, weight: 1, label: 'PC1 opens web2 through the host'},
    ],
    firewall_dmz: [
        {id: 'T1', type: 'http', src: 'OUT', host: '172.16.0.10', expectStatus: 200, weight: 2, label: 'The outside opens the web server in the DMZ'},
        {id: 'T2', type: 'ping', src: 'OUT', dst: '192.168.1.10', expectSuccess: false, weight: 1, label: 'The outside does not reach the inside network'},
        {id: 'T3', type: 'port_zone', device: 'FW', iface: 'g0/2', zone: 'dmz', weight: 1, label: 'The port to the web server is in the DMZ'},
    ],
    port_scan_ids: [
        {id: 'T1', type: 'ids_enabled', device: 'SW1', weight: 1, label: 'The IDS of SW1 is on'},
        {id: 'T2', type: 'port_scan', attacker: 'KALI', target: '192.168.1.20', ids: 'SW1', expectDetected: true, weight: 1, label: 'A scan of the server is detected'},
    ],
    arp_mitm: [
        {id: 'T1', type: 'arp_inspection', device: 'SW1', weight: 1, label: 'ARP inspection is on'},
        {id: 'T2', type: 'arp_attack', attacker: 'KALI', victim: '192.168.1.10', gateway: '192.168.1.1', expectSuccess: false, weight: 2, label: 'ARP spoofing of PC1 fails'},
        {id: 'T3', type: 'ping', src: 'PC1', dst: '192.168.1.1', expectSuccess: true, weight: 1, label: 'PC1 still reaches the gateway'},
    ],
    dhcp_snooping: [
        {id: 'T1', type: 'dhcp_snooping', device: 'SW1', trustedPort: 'FastEthernet0/3', weight: 2, label: 'Snooping trusts only the port of the real server'},
        {id: 'T2', type: 'dhcp', client: 'PC1', expectSubnet: '192.168.1.0/24', weight: 1, label: 'PC1 gets an address'},
    ],
    proxy_filter: [
        {id: 'T1', type: 'proxy_block', server: 'PROXY', domain: 'www.igre.rs', weight: 2, label: 'The proxy blocks igre.rs'},
        {id: 'T2', type: 'http', src: 'PC1', host: 'www.skola.rs', expectStatus: 200, weight: 1, label: 'PC1 opens the school site'},
    ],
    wifi_hardening: [
        {id: 'T1', type: 'wifi_security', device: 'AP', security: 'wpa2', weight: 2, label: 'The access point uses WPA2'},
        {id: 'T2', type: 'ping', src: 'LAP', dst: '192.168.1.20', expectSuccess: true, weight: 1, label: 'The laptop still reaches the server'},
    ],
    connect_two_lans: [
        {id: 'T1', type: 'interface', device: 'R1', iface: 'g0/0', expectUp: true, expectIp: '192.168.10.1', weight: 1, label: 'R1 g0/0 is up with 192.168.10.1'},
        {id: 'T2', type: 'interface', device: 'R1', iface: 'g0/1', expectUp: true, expectIp: '192.168.20.1', weight: 1, label: 'R1 g0/1 is up with 192.168.20.1'},
        {id: 'T3', type: 'ping', src: 'PC-A', dst: '192.168.20.10', expectSuccess: true, weight: 2, label: 'PC-A pings PC-B'},
    ],
    ap_modes: [
        {id: 'T1', type: 'wifi_associated', device: 'LAP', expectAp: 'AP2', weight: 1, label: 'LAP uses the repeater AP2'},
        {id: 'T2', type: 'ping', src: 'PC2', dst: '192.168.1.20', expectSuccess: true, weight: 2, label: 'The wired PC2 reaches the server through AP3'},
    ],
    capstone_cafe: [
        {id: 'T1', type: 'dhcp', client: 'PC1', expectSubnet: '192.168.50.0/24', weight: 1, label: 'PC1 gets an address'},
        {id: 'T2', type: 'nat_config', device: 'R1', expectOverload: true, expectInside: 'g0/0', expectOutside: 'g0/1', weight: 1, label: 'R1 translates the addresses of the cafe'},
        {id: 'T3', type: 'wifi_security', device: 'AP', security: 'wpa2', weight: 1, label: 'The Wi-Fi network is protected with WPA2'},
        {id: 'T4', type: 'dhcp', client: 'LAP', expectSubnet: '192.168.50.0/24', weight: 1, label: 'LAP gets an address over Wi-Fi'},
        {id: 'T5', type: 'ping', src: 'PC1', dst: '203.0.113.2', expectSuccess: true, weight: 2, label: 'PC1 reaches the provider'},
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
    presetSel.addEventListener('change', () => {
        const sample = PRESET_TESTS[presetSel.value];
        if (sample) {
            testsArea.value = JSON.stringify(sample, null, 2);
            testsArea.dispatchEvent(new Event('change'));
        }
    });
}
