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
$string['builder_runtests'] = 'Testiraj provere';
$string['builder_togglejson'] = 'Prikaži/sakrij JSON';
$string['builder_weight'] = 'Težina';
$string['cachedef_grades'] = 'Serverski verifikovane NetLab runner ocene';
$string['error_invalidtests'] = 'Testovi za ocenjivanje moraju biti ispravan JSON niz.';
$string['error_invalidtopology'] = 'Prilagođena početna topologija mora biti ispravan netlab/v1 JSON sa poljem devices.';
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
$string['privacy:metadata:runner'] = 'Kada je podešen CodeLab Runner za ispitnu verifikaciju ili se koristi CodeLab ključ za povezivanje, predata JSON topologija se šalje na determinističko ocenjivanje.';
$string['privacy:metadata:runner:site'] = 'Kratka oznaka Moodle sajta, napravljena od njegove adrese ili navedena u ključu za povezivanje.';
$string['privacy:metadata:runner:topology'] = 'Predata NetLab topologija u JSON formatu.';
$string['runnersecret'] = 'Deljena tajna runner-a';
$string['runnersecret_desc'] = 'HMAC-SHA256 tajna deljena sa CodeLab Runner servisom.';
$string['runnertimeout'] = 'Vremensko ograničenje runner-a (sekunde)';
$string['runnertimeout_desc'] = 'Maksimalno vreme u sekundama čekanja odgovora serverskog NetLab runner-a.';
$string['runnerurl'] = 'CodeLab Runner URL (opciono)';
$string['runnerurl_desc'] = 'Adresa CodeLab Runner servisa 0.45.0 ili novijeg (POST /netlab/grade). On simulira predatu mrežu na serveru, pa ping, rutiranje i druge dinamičke provere ne zavise od pregledača učenika. Ako servis ne odgovori, koriste se rezultati iz pregledača. Ostavite prazno da se koriste samo oni, osim ako je ispod uključen CodeLab ključ za povezivanje.';
$string['starter_192_168_1_200_is_reserved_for_pc2'] = '192.168.1.200 je rezervisana za PC2';
$string['starter_a_scan_of_the_server_is_detected'] = 'Skeniranje servera je otkriveno';
$string['starter_a_shielded_or_optical_cable_next_to_the'] = 'Oklopljeni ili optički kabl pored motora';
$string['starter_adminpc_authenticates_via_ssh'] = 'AdminPC se prijavljuje preko SSH-a';
$string['starter_arp_inspection_is_on'] = 'ARP inspekcija je uključena';
$string['starter_arp_spoofing_of_pc1_fails'] = 'ARP spoofing računara PC1 ne uspeva';
$string['starter_assign_sw2_fa0_1_to_vlan_10'] = 'Dodeli SW2 fa0/1 u VLAN 10';
$string['starter_dns_resolves_www_tsp_edu_rs'] = 'DNS razrešava www.tsp.edu.rs';
$string['starter_domaci_txt_is_uploaded_to_the_ftp_server'] = 'domaci.txt je otpremljen na FTP server';
$string['starter_enable_r1_g0_1'] = 'Uključi R1 g0/1';
$string['starter_enable_trunk_sw2_g0_1'] = 'Uključi trunk SW2 g0/1';
$string['starter_ext_opens_the_web_server_through_static_nat'] = 'EXT otvara veb server preko statičkog NAT-a';
$string['starter_hq_pc_pings_branch_pc_through_gre_tunnel0'] = 'HQ-PC pinguje Branch-PC kroz GRE Tunnel0';
$string['starter_http_200_ok_from_webserver'] = 'HTTP 200 OK sa WebServer-a';
$string['starter_http_blocked_by_extended_acl'] = 'HTTP je blokiran proširenom ACL listom';
$string['starter_icmp_ping_permitted'] = 'ICMP ping je dozvoljen';
$string['starter_inter_vlan_ping_pc1_pc2'] = 'Inter-VLAN ping PC1 -> PC2';
$string['starter_ipv6_ping_pc1_pc2'] = 'IPv6 ping PC1 -> PC2';
$string['starter_ipv6_ping_pc1_pc2_over_ospfv3'] = 'IPv6 ping PC1 -> PC2 preko OSPFv3';
$string['starter_lap_gets_an_address_over_wi_fi'] = 'LAP dobija adresu preko Wi-Fi mreže';
$string['starter_lap_uses_the_repeater_ap2'] = 'LAP koristi repetitor AP2';
$string['starter_laptop1_associated_with_wifi_ap'] = 'Laptop1 je povezan sa WiFi-AP';
$string['starter_laptop1_gets_dhcp_lease_over_wi_fi'] = 'Laptop1 dobija DHCP zakup preko Wi-Fi mreže';
$string['starter_laptop1_reaches_web_portal'] = 'Laptop1 stiže do veb portala';
$string['starter_loop_free_l2_connectivity'] = 'L2 povezanost bez petlji';
$string['starter_mx_record_of_skola_rs_points_to_mail'] = 'MX zapis domena skola.rs pokazuje na mail.skola.rs';
$string['starter_non_overlapping_vlsm_allocation_inside_192_168_10'] = 'VLSM raspodela bez preklapanja unutar 192.168.10.0/24';
$string['starter_optical_fiber_between_the_buildings'] = 'Optičko vlakno između zgrada';
$string['starter_ospf_prefers_gigabit_path_via_r2'] = 'OSPF bira Gigabit putanju preko R2';
$string['starter_pat_is_configured_on_r1'] = 'PAT je podešen na R1';
$string['starter_pc1_cable_is_straight_through_t568b'] = 'Kabl računara PC1 je prav T568B';
$string['starter_pc1_does_not_see_the_vm_behind_nat'] = 'PC1 ne vidi VM iza NAT-a';
$string['starter_pc1_gets_a_page_through_the_proxy'] = 'PC1 dobija stranicu preko proksija';
$string['starter_pc1_gets_an_address'] = 'PC1 dobija adresu';
$string['starter_pc1_gets_dhcp_lease_via_relay'] = 'PC1 dobija DHCP zakup preko relay-a';
$string['starter_pc1_opens_blog_skola_rs'] = 'PC1 otvara blog.skola.rs';
$string['starter_pc1_opens_the_school_site'] = 'PC1 otvara sajt škole';
$string['starter_pc1_opens_the_web_page_over_tcp'] = 'PC1 otvara veb stranicu preko TCP-a';
$string['starter_pc1_opens_the_web_server_of_the_vm'] = 'PC1 otvara veb server virtuelne mašine';
$string['starter_pc1_opens_the_web_server_through_the_host'] = 'PC1 otvara veb server preko domaćina';
$string['starter_pc1_opens_web2_through_the_host'] = 'PC1 otvara web2 preko domaćina';
$string['starter_pc1_opens_www_skola_rs'] = 'PC1 otvara www.skola.rs';
$string['starter_pc1_pings_pc2'] = 'PC1 pinguje PC2';
$string['starter_pc1_pings_pc2_across_etherchannel'] = 'PC1 pinguje PC2 preko EtherChannel-a';
$string['starter_pc1_pings_pc2_in_vlan_10'] = 'PC1 pinguje PC2 u VLAN-u 10';
$string['starter_pc1_pings_pc2_via_ripv2'] = 'PC1 pinguje PC2 preko RIPv2';
$string['starter_pc1_pings_pc3'] = 'PC1 pinguje PC3';
$string['starter_pc1_pings_pc3_over_eigrp_routes'] = 'PC1 pinguje PC3 preko EIGRP ruta';
$string['starter_pc1_reaches_coresrv_through_the_vrrp_gateway'] = 'PC1 stiže do CoreSrv preko VRRP gejtveja';
$string['starter_pc1_reaches_coresrv_via_vip'] = 'PC1 stiže do CoreSrv preko VIP adrese';
$string['starter_pc1_reaches_isp'] = 'PC1 stiže do ISP-a';
$string['starter_pc1_reaches_opsserver'] = 'PC1 stiže do OpsServer';
$string['starter_pc1_reaches_r2_through_both_switches'] = 'PC1 stiže do R2 kroz oba sviča';
$string['starter_pc1_reaches_the_isp_through_pat'] = 'PC1 stiže do ISP-a preko PAT-a';
$string['starter_pc1_reaches_the_mail_server'] = 'PC1 stiže do mejl servera';
$string['starter_pc1_reaches_the_provider'] = 'PC1 stiže do provajdera';
$string['starter_pc1_reaches_the_server_behind_the_router'] = 'PC1 stiže do servera iza rutera';
$string['starter_pc1_resolves_mail_skola_rs'] = 'PC1 razrešava mail.skola.rs';
$string['starter_pc1_resolves_the_name_over_udp'] = 'PC1 razrešava ime preko UDP-a';
$string['starter_pc1_resolves_www_skola_rs_through_the_resolver'] = 'PC1 razrešava www.skola.rs preko resolvera';
$string['starter_pc1_sees_the_bridged_vm'] = 'PC1 vidi VM u bridge režimu';
$string['starter_pc1_still_reaches_the_gateway'] = 'PC1 i dalje stiže do gejtveja';
$string['starter_pc2_gets_an_address'] = 'PC2 dobija adresu';
$string['starter_pc_a1_has_a_private_class_a_address'] = 'PC-A1 ima privatnu adresu klase A';
$string['starter_pc_a_pings_pc_b'] = 'PC-A pinguje PC-B';
$string['starter_pc_as1_reaches_cloudsrv'] = 'PC-AS1 stiže do CloudSrv';
$string['starter_pc_b1_has_a_private_class_b_address'] = 'PC-B1 ima privatnu adresu klase B';
$string['starter_pc_c1_has_a_private_class_c_address'] = 'PC-C1 ima privatnu adresu klase C';
$string['starter_port_8080_of_the_host_leads_to_port'] = 'Port 8080 domaćina vodi na port 80 servera WEB';
$string['starter_r1_establishes_ebgp_peer_with_isp'] = 'R1 uspostavlja eBGP susedstvo sa ISP-om';
$string['starter_r1_forms_2_full_ospf_neighbors'] = 'R1 gradi 2 FULL OSPF suseda';
$string['starter_r1_g0_0_is_up_with_192_168'] = 'R1 g0/0 je uključen sa adresom 192.168.10.1';
$string['starter_r1_g0_1_is_up_with_192_168'] = 'R1 g0/1 je uključen sa adresom 192.168.20.1';
$string['starter_r1_is_hsrp_active'] = 'R1 je HSRP Active';
$string['starter_r1_records_pat_translation'] = 'R1 beleži PAT translaciju';
$string['starter_r1_translates_the_addresses_of_the_cafe'] = 'R1 prevodi adrese kafea';
$string['starter_route_passes_via_r2'] = 'Ruta prolazi preko R2';
$string['starter_same_vlan_10_connectivity'] = 'Povezanost u istom VLAN-u (10)';
$string['starter_sniffer1_captures_traffic'] = 'Sniffer1 hvata saobraćaj';
$string['starter_snooping_trusts_only_the_port_of_the_real'] = 'Snooping veruje samo portu pravog servera';
$string['starter_students_reach_the_internet_through_pat'] = 'Učenici stižu do Interneta preko PAT-a';
$string['starter_svi_inter_vlan_ping'] = 'SVI Inter-VLAN ping';
$string['starter_sw1_is_stp_root_bridge'] = 'SW1 je STP Root Bridge';
$string['starter_teachers_reach_the_school_server'] = 'Nastavnici stižu do školskog servera';
$string['starter_the_a_record_of_www_skola_rs_is'] = 'A zapis za www.skola.rs je ispravljen';
$string['starter_the_access_point_uses_wpa2'] = 'Pristupna tačka koristi WPA2';
$string['starter_the_admin_pc_reaches_the_server'] = 'Administratorski računar stiže do servera';
$string['starter_the_cable_is_a_crossover_cable'] = 'Kabl je ukršteni kabl';
$string['starter_the_class_a_pair_talks'] = 'Par iz klase A komunicira';
$string['starter_the_class_b_pair_talks'] = 'Par iz klase B komunicira';
$string['starter_the_class_c_pair_talks'] = 'Par iz klase C komunicira';
$string['starter_the_client_vm_gets_an_address'] = 'Klijentska VM dobija adresu';
$string['starter_the_client_vm_is_on_the_internal_network'] = 'Klijentska VM je u internoj mreži lab';
$string['starter_the_ids_of_sw1_is_on'] = 'IDS na SW1 je uključen';
$string['starter_the_internal_vms_see_each_other'] = 'Interne VM se međusobno vide';
$string['starter_the_laptop_still_reaches_the_server'] = 'Laptop i dalje stiže do servera';
$string['starter_the_name_server_of_skola_rs_keeps_the'] = 'Imenski server domena skola.rs čuva MX zapis';
$string['starter_the_outside_does_not_reach_the_inside_network'] = 'Spoljašnja mreža ne stiže do unutrašnje mreže';
$string['starter_the_outside_opens_the_web_server_in_the'] = 'Spoljašnja mreža otvara veb server u DMZ';
$string['starter_the_port_to_the_web_server_is_in'] = 'Port ka veb serveru je u DMZ';
$string['starter_the_proxy_balances_between_app1_and_app2'] = 'Proksi balansira između APP1 i APP2';
$string['starter_the_proxy_blocks_igre_rs'] = 'Proksi blokira igre.rs';
$string['starter_the_service_answers_100_requests_10_at_a'] = 'Servis odgovara na 100 zahteva, po 10 istovremeno';
$string['starter_the_student_pc_gets_a_vlan_10_lease'] = 'Učenički računar dobija zakup iz VLAN-a 10';
$string['starter_the_student_pc_is_blocked_by_the_standard'] = 'Učenički računar je blokiran standardnom ACL listom';
$string['starter_the_teacher_pc_gets_a_vlan_20_lease'] = 'Nastavnički računar dobija zakup iz VLAN-a 20';
$string['starter_the_user_ana_can_list_the_files'] = 'Korisnik ana može da izlista fajlove';
$string['starter_the_vm_web_is_bridged'] = 'VM WEB je u bridge režimu';
$string['starter_the_wi_fi_network_is_protected_with_wpa2'] = 'Wi-Fi mreža je zaštićena WPA2 protokolom';
$string['starter_the_wired_pc2_reaches_the_server_through_ap3'] = 'Žični PC2 stiže do servera preko AP3';
$string['starter_two_26_subnets_of_192_168_50_0'] = 'Dve /26 podmreže mreže 192.168.50.0/24';
$string['starter_virtual_host_blog_skola_rs_with_its_documentroot'] = 'Virtuelni host blog.skola.rs sa svojim DocumentRoot-om';
$string['starter_vlan_10_isolated_from_vlan_20'] = 'VLAN 10 je izolovan od VLAN-a 20';
$string['starter_vlsm_plan_inside_for_and_hosts'] = 'VLSM plan unutar {net:base} za {num:a}, {num:b} i {num:c} hostova';
$string['starter_web1_is_published_on_port_8081'] = 'web1 je objavljen na portu 8081';
$string['starter_web2_is_published_on_port_8082'] = 'web2 je objavljen na portu 8082';
$string['usecodelabkey'] = 'Koristi CodeLab ključ za povezivanje';
$string['usecodelabkey_desc'] = 'Kada su adresa ili tajna runner-a iznad prazne, koristi se runner čiji je ključ za povezivanje unet u CodeLab dodatku za TinyMCE (tiny_codelab). Predate mreže učenika se tada šalju tom servisu, a provere se računaju u njegova ograničenja.';
$string['wiz_cables'] = 'Kablovi';
$string['wiz_devices'] = 'Uređaji';
$string['wiz_help1'] = 'Napravite mrežu od koje učenici kreću. Svaka izmena se upisuje u polje Početna topologija ispod.';
$string['wiz_help2'] = 'Označite šta učenici ne smeju da pomeraju, brišu ni ponovo povezuju. Isto možete desnim klikom na uređaj ili kabl na platnu.';
$string['wiz_help3'] = 'Težina testa određuje koliki deo ocene nosi: ocena je zbir težina položenih testova podeljen ukupnom težinom. Testovi se dodaju u alatu za ocenjivanje ispod.';
$string['wiz_load_preset'] = 'Počni ponovo od izabranog preseta';
$string['wiz_no_tests'] = 'Još nema testova za ocenjivanje.';
$string['wiz_none'] = 'Nema.';
$string['wiz_share'] = 'Udeo u oceni';
$string['wiz_step1'] = 'Početna topologija';
$string['wiz_step2'] = 'Zaključani delovi';
$string['wiz_step3'] = 'Bodovi';
$string['wiz_title'] = 'Čarobnjak za zadatak';
$string['wiz_total'] = 'Ukupna težina';
