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
 * Strings for component 'qtype_netlab', language 'pl'.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['allowtopologyedit'] = 'Pozwól studentom dodawać/usuwać urządzenia i kable';
$string['builder_addtest'] = '+ Dodaj test oceniający';
$string['builder_labelplaceholder'] = 'Opis testu';
$string['builder_remove'] = 'Usuń';
$string['builder_runtests'] = 'Przetestuj ocenianie';
$string['builder_togglejson'] = 'Przełącz surowy JSON';
$string['builder_weight'] = 'Waga';
$string['cachedef_grades'] = 'Oceny NetLab zweryfikowane przez runner na serwerze';
$string['error_invalidtests'] = 'Asercje oceniające muszą być poprawną tablicą JSON.';
$string['error_invalidtopology'] = 'Własna topologia początkowa musi być poprawnym JSON-em netlab/v1 z tablicą devices.';
$string['gradingtests'] = 'Asercje oceniające (JSON)';
$string['initialtopology'] = 'Własna topologia początkowa (netlab/v1 JSON, opcjonalnie)';
$string['noresponse'] = 'Nie przesłano konfiguracji sieci';
$string['personalvalues'] = 'Indywidualne wartości dla studenta: {net:base/22} generuje losową sieć, {num:hosts:50-200} losową liczbę; odwołuj się do nich jako {net:base}, {num:hosts}, {mask:base} oraz {host:base+1}. Działają w treści pytania, topologii początkowej i asercjach oceniających.';
$string['pleaseconfigurenetwork'] = 'Skorzystaj z symulatora sieci przed przesłaniem odpowiedzi.';
$string['pluginname'] = 'Symulacja sieci NetLab';
$string['pluginname_help'] = 'Studenci budują, konfigurują lub diagnozują działającą sieć komputerową (GUI + CLI systemu sieciowego) i są automatycznie oceniani pod kątem łączności, podziału na podsieci VLSM oraz stanu protokołów.';
$string['pluginnameadding'] = 'Dodawanie pytania z symulacją sieci NetLab';
$string['pluginnameediting'] = 'Edycja pytania z symulacją sieci NetLab';
$string['pluginnamesummary'] = 'Interaktywne pytanie z symulacją sieci komputerowych z automatycznym ocenianiem.';
$string['preset'] = 'Szablon topologii bazowej';
$string['preset_acl_http'] = 'Rozszerzona ACL (blokuj HTTP, zezwól na Ping)';
$string['preset_ap_modes'] = 'Tryby punktu dostępowego: AP, Repeater, Klient';
$string['preset_arp_mitm'] = 'ARP Spoofing i inspekcja ARP';
$string['preset_basic_lan'] = 'Podstawowa sieć LAN (Switch + 3 PC)';
$string['preset_cable_choice'] = 'Dobór kabla: długość i zakłócenia';
$string['preset_cable_crossover'] = 'Zarabianie kabla: krosowany (Crossover)';
$string['preset_cable_straight'] = 'Zarabianie kabla: prosty (Straight-Through)';
$string['preset_cable_troubleshoot'] = 'Tester kabli: znajdź uszkodzony kabel';
$string['preset_capstone_cafe'] = 'Projekt: kafejka internetowa';
$string['preset_cdp_lldp'] = 'Wykrywanie sąsiadów CDP i LLDP';
$string['preset_connect_two_lans'] = 'Połącz dwie sieci LAN routerem';
$string['preset_dhcp_dora'] = 'DHCP: komunikaty DORA i rezerwacja';
$string['preset_dhcp_snooping'] = 'Nieautoryzowany serwer DHCP i DHCP Snooping';
$string['preset_dhcp_web'] = 'DHCP Relay + DNS + HTTP + ACL';
$string['preset_dns_hierarchy'] = 'Hierarchia DNS: root, .rs, skola.rs';
$string['preset_dns_mail_mx'] = 'Rekord DNS MX i poczta';
$string['preset_ebgp'] = 'eBGP między dwoma systemami autonomicznymi';
$string['preset_eigrp'] = 'Routing dynamiczny EIGRP (AS 100)';
$string['preset_email_imap'] = 'Usługi użytkownika: IMAP obok POP3';
$string['preset_etherchannel'] = 'Agregacja łączy EtherChannel (LACP)';
$string['preset_file_service_ftp'] = 'Usługa plików: FTP (aktywny i pasywny)';
$string['preset_firewall_dmz'] = 'Zapora i DMZ: udostępnij tylko serwer WWW';
$string['preset_gre'] = 'Tunel GRE (Site-to-Site przez ISP)';
$string['preset_hsrp'] = 'Redundancja bramy HSRP (Active/Standby)';
$string['preset_http_load_test'] = 'Test obciążeniowy usługi WWW';
$string['preset_http_vhosts'] = 'Serwer WWW: hosty wirtualne i dziennik dostępu';
$string['preset_intervlan'] = 'Tradycyjny routing Inter-VLAN (jeden kabel na VLAN)';
$string['preset_ipv4_classes'] = 'Klasy adresów IPv4 A, B i C';
$string['preset_ipv6'] = 'IPv6 Dual-Stack + NDP + EUI-64';
$string['preset_l3_svi'] = 'Routing Inter-VLAN na przełączniku L3 (SVI)';
$string['preset_nat_pat'] = 'NAT / PAT Overload do ISP';
$string['preset_ops_sniffer'] = 'Analizator pakietów + Syslog + TFTP + Poczta';
$string['preset_ospf'] = 'OSPFv2 (3 routery)';
$string['preset_ospfv3'] = 'Routing IPv6: OSPFv3 i SLAAC';
$string['preset_port_scan_ids'] = 'Skanowanie portów i IDS';
$string['preset_portsec_ssh'] = 'Port Security + zarządzanie SSH';
$string['preset_proxy_filter'] = 'Serwer proxy filtrujący domeny';
$string['preset_public_private_nat'] = 'Adresy publiczne i prywatne: po co NAT';
$string['preset_reverse_proxy'] = 'Odwrotne proxy i równoważenie obciążenia';
$string['preset_ripv2'] = 'Routing dynamiczny RIPv2 (liczba przeskoków)';
$string['preset_roas'] = 'VLAN + Router-on-a-Stick';
$string['preset_school'] = 'Projekt: mała szkoła (VLAN + DHCP + NAT + ACL)';
$string['preset_static_nat'] = 'Statyczny NAT (serwer WWW za routerem)';
$string['preset_static_routing'] = 'Routing statyczny (2 routery, 3 sieci)';
$string['preset_std_acl'] = 'Standardowa ACL (tylko administrator ma dostęp do serwera)';
$string['preset_stp'] = 'STP (802.1D) zapobieganie pętlom';
$string['preset_subnet_fixed'] = 'Podsieci: maska o stałej długości';
$string['preset_subnet_vlsm_personal'] = 'Podsieci: plan VLSM z indywidualnymi wartościami';
$string['preset_tcp_handshake'] = 'TCP: trójstronne uzgadnianie (Three-Way Handshake)';
$string['preset_topology_bus'] = 'Topologia: magistrala';
$string['preset_topology_extended_star'] = 'Topologia: rozszerzona gwiazda';
$string['preset_topology_mesh'] = 'Topologia: pełna siatka (Mesh)';
$string['preset_topology_ring'] = 'Topologia: pierścień';
$string['preset_topology_star'] = 'Topologia: gwiazda';
$string['preset_troubleshooting'] = 'Diagnostyka 1 (Router i brama)';
$string['preset_troubleshooting_dhcp'] = 'Diagnostyka DHCP: Relay, pula i brama';
$string['preset_troubleshooting_dns'] = 'Diagnostyka DNS: błędny rekord';
$string['preset_troubleshooting_vlan'] = 'Diagnostyka 2 (VLAN i Trunk)';
$string['preset_udp_dns'] = 'UDP: zapytanie DNS bez uzgadniania połączenia';
$string['preset_vlan_trunk'] = 'VLAN + Trunk 802.1Q (2 przełączniki)';
$string['preset_vlsm'] = 'Podział VLSM (/26, /27, /30)';
$string['preset_vm_bridged_service'] = 'Diagnostyka VM: serwer WWW niewidoczny dla sieci LAN';
$string['preset_vm_internal_lab'] = 'Łączenie VM: sieć wewnętrzna z DHCP';
$string['preset_vm_nat_forward'] = 'VM za NAT-em: przekierowanie portów';
$string['preset_vm_network_modes'] = 'Maszyny wirtualne: tryby sieciowe';
$string['preset_vm_vs_container'] = 'VM i kontenery: współdzielone jądro i mapowanie portów';
$string['preset_vrrp'] = 'Redundancja bramy VRRP (Master/Backup)';
$string['preset_wifi'] = 'Wi-Fi (WPA2-PSK) + DHCP + serwer WWW';
$string['preset_wifi_hardening'] = 'Zabezpieczanie sieci Wi-Fi: WEP, ukryty SSID, filtr MAC';
$string['privacy:metadata'] = 'Typ pytania NetLab nie przechowuje żadnych danych osobowych poza standardowymi podejściami do pytań w Moodle.';
$string['privacy:metadata:runner'] = 'Gdy skonfigurowano CodeLab Runner do weryfikacji egzaminacyjnej lub używany jest klucz połączenia CodeLab, przesłany JSON topologii jest wysyłany do niego w celu deterministycznej oceny.';
$string['privacy:metadata:runner:site'] = 'Krótki identyfikator witryny Moodle utworzony z jej adresu lub podany w kluczu połączenia.';
$string['privacy:metadata:runner:topology'] = 'Przesłany JSON topologii NetLab.';
$string['runnersecret'] = 'Wspólny sekret runnera';
$string['runnersecret_desc'] = 'Sekret HMAC-SHA256 współdzielony z usługą CodeLab Runner.';
$string['runnertimeout'] = 'Limit czasu runnera (sekundy)';
$string['runnertimeout_desc'] = 'Maksymalny czas oczekiwania w sekundach na serwerowy runner NetLab.';
$string['runnerurl'] = 'Adres URL CodeLab Runner (opcjonalnie)';
$string['runnerurl_desc'] = 'Adres serwera CodeLab Runner 0.45.0 lub nowszego (POST /netlab/grade). Symuluje on przesłaną sieć na serwerze, więc ping, routing i inne testy dynamiczne nie zależą od przeglądarki studenta. Jeśli runner nie odpowie, używane są wyniki z przeglądarki. Pozostaw puste, aby korzystać wyłącznie z tych wyników, chyba że używany jest klucz połączenia CodeLab (poniżej).';
$string['starter_192_168_1_200_is_reserved_for_pc2'] = '192.168.1.200 jest zarezerwowane dla PC2';
$string['starter_a_scan_of_the_server_is_detected'] = 'Wykryto skanowanie serwera';
$string['starter_a_shielded_or_optical_cable_next_to_the'] = 'Kabel ekranowany lub światłowodowy obok silników';
$string['starter_adminpc_authenticates_via_ssh'] = 'AdminPC uwierzytelnia się przez SSH';
$string['starter_arp_inspection_is_on'] = 'Inspekcja ARP jest włączona';
$string['starter_arp_spoofing_of_pc1_fails'] = 'ARP spoofing wobec PC1 nie powodzi się';
$string['starter_assign_sw2_fa0_1_to_vlan_10'] = 'Przypisz SW2 fa0/1 do VLAN 10';
$string['starter_dns_resolves_www_tsp_edu_rs'] = 'DNS rozwiązuje www.tsp.edu.rs';
$string['starter_domaci_txt_is_uploaded_to_the_ftp_server'] = 'Plik domaci.txt jest przesłany na serwer FTP';
$string['starter_enable_r1_g0_1'] = 'Włącz R1 g0/1';
$string['starter_enable_trunk_sw2_g0_1'] = 'Włącz trunk na SW2 g0/1';
$string['starter_ext_opens_the_web_server_through_static_nat'] = 'EXT otwiera serwer WWW przez statyczny NAT';
$string['starter_hq_pc_pings_branch_pc_through_gre_tunnel0'] = 'HQ-PC pinguje Branch-PC przez tunel GRE Tunnel0';
$string['starter_http_200_ok_from_webserver'] = 'HTTP 200 OK z WebServer';
$string['starter_http_blocked_by_extended_acl'] = 'HTTP zablokowany przez rozszerzoną ACL';
$string['starter_icmp_ping_permitted'] = 'Ping ICMP dozwolony';
$string['starter_inter_vlan_ping_pc1_pc2'] = 'Ping Inter-VLAN PC1 -> PC2';
$string['starter_ipv6_ping_pc1_pc2'] = 'Ping IPv6 PC1 -> PC2';
$string['starter_ipv6_ping_pc1_pc2_over_ospfv3'] = 'Ping IPv6 PC1 -> PC2 przez OSPFv3';
$string['starter_lap_gets_an_address_over_wi_fi'] = 'LAP otrzymuje adres przez Wi-Fi';
$string['starter_lap_uses_the_repeater_ap2'] = 'LAP korzysta z repeatera AP2';
$string['starter_laptop1_associated_with_wifi_ap'] = 'Laptop1 połączony z WiFi-AP';
$string['starter_laptop1_gets_dhcp_lease_over_wi_fi'] = 'Laptop1 otrzymuje dzierżawę DHCP przez Wi-Fi';
$string['starter_laptop1_reaches_web_portal'] = 'Laptop1 osiąga portal WWW';
$string['starter_loop_free_l2_connectivity'] = 'Łączność L2 bez pętli';
$string['starter_mx_record_of_skola_rs_points_to_mail'] = 'Rekord MX dla skola.rs wskazuje na mail.skola.rs';
$string['starter_non_overlapping_vlsm_allocation_inside_192_168_10'] = 'Nienakładający się przydział VLSM wewnątrz 192.168.10.0/24';
$string['starter_optical_fiber_between_the_buildings'] = 'Światłowód między budynkami';
$string['starter_ospf_prefers_gigabit_path_via_r2'] = 'OSPF preferuje ścieżkę Gigabit przez R2';
$string['starter_pat_is_configured_on_r1'] = 'PAT jest skonfigurowany na R1';
$string['starter_pc1_cable_is_straight_through_t568b'] = 'Kabel PC1 to kabel prosty T568B';
$string['starter_pc1_does_not_see_the_vm_behind_nat'] = 'PC1 nie widzi VM za NAT-em';
$string['starter_pc1_gets_a_page_through_the_proxy'] = 'PC1 pobiera stronę przez proxy';
$string['starter_pc1_gets_an_address'] = 'PC1 otrzymuje adres';
$string['starter_pc1_gets_dhcp_lease_via_relay'] = 'PC1 otrzymuje dzierżawę DHCP przez Relay';
$string['starter_pc1_opens_blog_skola_rs'] = 'PC1 otwiera blog.skola.rs';
$string['starter_pc1_opens_the_school_site'] = 'PC1 otwiera stronę szkoły';
$string['starter_pc1_opens_the_web_page_over_tcp'] = 'PC1 otwiera stronę WWW przez TCP';
$string['starter_pc1_opens_the_web_server_of_the_vm'] = 'PC1 otwiera serwer WWW maszyny wirtualnej';
$string['starter_pc1_opens_the_web_server_through_the_host'] = 'PC1 otwiera serwer WWW przez hosta';
$string['starter_pc1_opens_web2_through_the_host'] = 'PC1 otwiera web2 przez hosta';
$string['starter_pc1_opens_www_skola_rs'] = 'PC1 otwiera www.skola.rs';
$string['starter_pc1_pings_pc2'] = 'PC1 pinguje PC2';
$string['starter_pc1_pings_pc2_across_etherchannel'] = 'PC1 pinguje PC2 przez EtherChannel';
$string['starter_pc1_pings_pc2_in_vlan_10'] = 'PC1 pinguje PC2 w VLAN 10';
$string['starter_pc1_pings_pc2_via_ripv2'] = 'PC1 pinguje PC2 przez RIPv2';
$string['starter_pc1_pings_pc3'] = 'PC1 pinguje PC3';
$string['starter_pc1_pings_pc3_over_eigrp_routes'] = 'PC1 pinguje PC3 po trasach EIGRP';
$string['starter_pc1_reaches_coresrv_through_the_vrrp_gateway'] = 'PC1 osiąga CoreSrv przez bramę VRRP';
$string['starter_pc1_reaches_coresrv_via_vip'] = 'PC1 osiąga CoreSrv przez VIP';
$string['starter_pc1_reaches_isp'] = 'PC1 osiąga ISP';
$string['starter_pc1_reaches_opsserver'] = 'PC1 osiąga OpsServer';
$string['starter_pc1_reaches_r2_through_both_switches'] = 'PC1 osiąga R2 przez oba przełączniki';
$string['starter_pc1_reaches_the_isp_through_pat'] = 'PC1 osiąga ISP przez PAT';
$string['starter_pc1_reaches_the_mail_server'] = 'PC1 osiąga serwer pocztowy';
$string['starter_pc1_reaches_the_provider'] = 'PC1 osiąga dostawcę';
$string['starter_pc1_reaches_the_server_behind_the_router'] = 'PC1 osiąga serwer za routerem';
$string['starter_pc1_resolves_mail_skola_rs'] = 'PC1 rozwiązuje mail.skola.rs';
$string['starter_pc1_resolves_the_name_over_udp'] = 'PC1 rozwiązuje nazwę przez UDP';
$string['starter_pc1_resolves_www_skola_rs_through_the_resolver'] = 'PC1 rozwiązuje www.skola.rs przez resolver';
$string['starter_pc1_sees_the_bridged_vm'] = 'PC1 widzi VM w trybie mostkowym';
$string['starter_pc1_still_reaches_the_gateway'] = 'PC1 nadal osiąga bramę';
$string['starter_pc2_gets_an_address'] = 'PC2 otrzymuje adres';
$string['starter_pc_a1_has_a_private_class_a_address'] = 'PC-A1 ma prywatny adres klasy A';
$string['starter_pc_a_pings_pc_b'] = 'PC-A pinguje PC-B';
$string['starter_pc_as1_reaches_cloudsrv'] = 'PC-AS1 osiąga CloudSrv';
$string['starter_pc_b1_has_a_private_class_b_address'] = 'PC-B1 ma prywatny adres klasy B';
$string['starter_pc_c1_has_a_private_class_c_address'] = 'PC-C1 ma prywatny adres klasy C';
$string['starter_port_8080_of_the_host_leads_to_port'] = 'Port 8080 hosta prowadzi do portu 80 na WEB';
$string['starter_r1_establishes_ebgp_peer_with_isp'] = 'R1 nawiązuje sąsiedztwo eBGP z ISP';
$string['starter_r1_forms_2_full_ospf_neighbors'] = 'R1 tworzy 2 sąsiadów OSPF w stanie FULL';
$string['starter_r1_g0_0_is_up_with_192_168'] = 'R1 g0/0 działa z adresem 192.168.10.1';
$string['starter_r1_g0_1_is_up_with_192_168'] = 'R1 g0/1 działa z adresem 192.168.20.1';
$string['starter_r1_is_hsrp_active'] = 'R1 jest HSRP Active';
$string['starter_r1_records_pat_translation'] = 'R1 rejestruje translację PAT';
$string['starter_r1_translates_the_addresses_of_the_cafe'] = 'R1 tłumaczy adresy kafejki';
$string['starter_route_passes_via_r2'] = 'Trasa przebiega przez R2';
$string['starter_same_vlan_10_connectivity'] = 'Łączność w tym samym VLAN (10)';
$string['starter_sniffer1_captures_traffic'] = 'Sniffer1 przechwytuje ruch';
$string['starter_snooping_trusts_only_the_port_of_the_real'] = 'Snooping ufa tylko portowi prawdziwego serwera';
$string['starter_students_reach_the_internet_through_pat'] = 'Studenci łączą się z Internetem przez PAT';
$string['starter_svi_inter_vlan_ping'] = 'Ping Inter-VLAN przez SVI';
$string['starter_sw1_is_stp_root_bridge'] = 'SW1 jest mostem głównym STP';
$string['starter_teachers_reach_the_school_server'] = 'Nauczyciele osiągają serwer szkolny';
$string['starter_the_a_record_of_www_skola_rs_is'] = 'Rekord A dla www.skola.rs jest poprawiony';
$string['starter_the_access_point_uses_wpa2'] = 'Punkt dostępowy używa WPA2';
$string['starter_the_admin_pc_reaches_the_server'] = 'Komputer administratora osiąga serwer';
$string['starter_the_cable_is_a_crossover_cable'] = 'Kabel jest kablem krosowanym';
$string['starter_the_class_a_pair_talks'] = 'Para klasy A komunikuje się';
$string['starter_the_class_b_pair_talks'] = 'Para klasy B komunikuje się';
$string['starter_the_class_c_pair_talks'] = 'Para klasy C komunikuje się';
$string['starter_the_client_vm_gets_an_address'] = 'VM kliencka otrzymuje adres';
$string['starter_the_client_vm_is_on_the_internal_network'] = 'VM kliencka znajduje się w sieci wewnętrznej lab';
$string['starter_the_ids_of_sw1_is_on'] = 'IDS na SW1 jest włączony';
$string['starter_the_internal_vms_see_each_other'] = 'Wewnętrzne VM widzą się nawzajem';
$string['starter_the_laptop_still_reaches_the_server'] = 'Laptop nadal osiąga serwer';
$string['starter_the_name_server_of_skola_rs_keeps_the'] = 'Serwer nazw skola.rs zachowuje rekord MX';
$string['starter_the_outside_does_not_reach_the_inside_network'] = 'Zewnętrzna sieć nie osiąga sieci wewnętrznej';
$string['starter_the_outside_opens_the_web_server_in_the'] = 'Zewnętrzna sieć otwiera serwer WWW w DMZ';
$string['starter_the_port_to_the_web_server_is_in'] = 'Port do serwera WWW znajduje się w DMZ';
$string['starter_the_proxy_balances_between_app1_and_app2'] = 'Proxy równoważy ruch między APP1 i APP2';
$string['starter_the_proxy_blocks_igre_rs'] = 'Proxy blokuje igre.rs';
$string['starter_the_service_answers_100_requests_10_at_a'] = 'Usługa odpowiada na 100 żądań, po 10 naraz';
$string['starter_the_student_pc_gets_a_vlan_10_lease'] = 'PC studenta otrzymuje dzierżawę z VLAN 10';
$string['starter_the_student_pc_is_blocked_by_the_standard'] = 'PC studenta jest blokowany przez standardową ACL';
$string['starter_the_teacher_pc_gets_a_vlan_20_lease'] = 'PC nauczyciela otrzymuje dzierżawę z VLAN 20';
$string['starter_the_user_ana_can_list_the_files'] = 'Użytkowniczka ana może wyświetlić listę plików';
$string['starter_the_vm_web_is_bridged'] = 'VM WEB działa w trybie mostkowym';
$string['starter_the_wi_fi_network_is_protected_with_wpa2'] = 'Sieć Wi-Fi jest chroniona przez WPA2';
$string['starter_the_wired_pc2_reaches_the_server_through_ap3'] = 'Przewodowy PC2 osiąga serwer przez AP3';
$string['starter_two_26_subnets_of_192_168_50_0'] = 'Dwie podsieci /26 z 192.168.50.0/24';
$string['starter_virtual_host_blog_skola_rs_with_its_documentroot'] = 'Host wirtualny blog.skola.rs z własnym DocumentRoot';
$string['starter_vlan_10_isolated_from_vlan_20'] = 'VLAN 10 odizolowany od VLAN 20';
$string['starter_vlsm_plan_inside_for_and_hosts'] = 'Plan VLSM wewnątrz {net:base} dla {num:a}, {num:b} i {num:c} hostów';
$string['starter_web1_is_published_on_port_8081'] = 'web1 jest opublikowany na porcie 8081';
$string['starter_web2_is_published_on_port_8082'] = 'web2 jest opublikowany na porcie 8082';
$string['usecodelabkey'] = 'Użyj klucza połączenia CodeLab';
$string['usecodelabkey_desc'] = 'Gdy adres URL lub sekret runnera powyżej są puste, używany jest hostowany runner, którego klucz połączenia ustawiono we wtyczce CodeLab dla TinyMCE (tiny_codelab). Przesłane sieci studentów są wtedy wysyłane do tej usługi, a testy liczą się do jej limitów.';
$string['wiz_cables'] = 'Kable';
$string['wiz_devices'] = 'Urządzenia';
$string['wiz_help1'] = 'Zbuduj sieć, od której zaczynają studenci. Każda zmiana jest zapisywana w polu Topologia początkowa poniżej.';
$string['wiz_help2'] = 'Zaznacz elementy, których studenci nie mogą przesuwać, usuwać ani przepinać. Możesz też kliknąć prawym przyciskiem urządzenie lub kabel na planszy.';
$string['wiz_help3'] = 'Waga testu określa jego udział w ocenie: ocena to suma wag zaliczonych testów podzielona przez łączną wagę. Testy dodaje się w kreatorze poniżej.';
$string['wiz_load_preset'] = 'Zacznij od nowa od wybranego szablonu';
$string['wiz_no_tests'] = 'Brak testów oceniających.';
$string['wiz_none'] = 'Brak.';
$string['wiz_share'] = 'Udział w ocenie';
$string['wiz_step1'] = 'Topologia początkowa';
$string['wiz_step2'] = 'Zablokowane elementy';
$string['wiz_step3'] = 'Punkty';
$string['wiz_title'] = 'Kreator zadania';
$string['wiz_total'] = 'Łączna waga';
