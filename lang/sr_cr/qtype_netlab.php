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
$string['builder_runtests'] = 'Тестирај провере';
$string['builder_togglejson'] = 'Прикажи/сакриј JSON';
$string['builder_weight'] = 'Тежина';
$string['cachedef_grades'] = 'Серверски верификоване NetLab runner оцене';
$string['error_invalidtests'] = 'Тестови за оцењивање морају бити исправан JSON низ.';
$string['error_invalidtopology'] = 'Прилагођена почетна топологија мора бити исправан netlab/v1 JSON са пољем devices.';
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
$string['preset_dns_hierarchy'] = 'DNS хијерархија: root, .rs, skola.rs';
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
$string['privacy:metadata:runner'] = 'Када је подешен CodeLab Runner за испитну верификацију или се користи CodeLab кључ за повезивање, предата JSON топологија се шаље на детерминистичко оцењивање.';
$string['privacy:metadata:runner:site'] = 'Кратка ознака Moodle сајта, направљена од његове адресе или наведена у кључу за повезивање.';
$string['privacy:metadata:runner:topology'] = 'Предата NetLab топологија у JSON формату.';
$string['runnersecret'] = 'Дељена тајна runner-а';
$string['runnersecret_desc'] = 'HMAC-SHA256 тајна дељена са CodeLab Runner сервисом.';
$string['runnertimeout'] = 'Временско ограничење runner-а (секунде)';
$string['runnertimeout_desc'] = 'Максимално време у секундама чекања одговора серверског NetLab runner-а.';
$string['runnerurl'] = 'CodeLab Runner URL (опционо)';
$string['runnerurl_desc'] = 'Адреса CodeLab Runner сервиса 0.45.0 или новијег (POST /netlab/grade). Он симулира предату мрежу на серверу, па пинг, рутирање и друге динамичке провере не зависе од прегледача ученика. Ако сервис не одговори, користе се резултати из прегледача. Оставите празно да се користе само они, осим ако је испод укључен CodeLab кључ за повезивање.';
$string['starter_192_168_1_200_is_reserved_for_pc2'] = '192.168.1.200 је резервисана за PC2';
$string['starter_a_scan_of_the_server_is_detected'] = 'Скенирање сервера је откривено';
$string['starter_a_shielded_or_optical_cable_next_to_the'] = 'Оклопљени или оптички кабл поред мотора';
$string['starter_adminpc_authenticates_via_ssh'] = 'AdminPC се пријављује преко SSH-а';
$string['starter_arp_inspection_is_on'] = 'ARP инспекција је укључена';
$string['starter_arp_spoofing_of_pc1_fails'] = 'ARP споофинг рачунара PC1 не успева';
$string['starter_assign_sw2_fa0_1_to_vlan_10'] = 'Додели SW2 fa0/1 у VLAN 10';
$string['starter_dns_resolves_www_tsp_edu_rs'] = 'DNS разрешава www.tsp.edu.rs';
$string['starter_domaci_txt_is_uploaded_to_the_ftp_server'] = 'domaci.txt је отпремљен на FTP сервер';
$string['starter_enable_r1_g0_1'] = 'Укључи R1 g0/1';
$string['starter_enable_trunk_sw2_g0_1'] = 'Укључи трунк SW2 g0/1';
$string['starter_ext_opens_the_web_server_through_static_nat'] = 'EXT отвара веб сервер преко статичког NAT-а';
$string['starter_hq_pc_pings_branch_pc_through_gre_tunnel0'] = 'HQ-PC пингује Бранцх-ПЦ кроз GRE Tunnel0';
$string['starter_http_200_ok_from_webserver'] = 'HTTP 200 OK са WebServer-а';
$string['starter_http_blocked_by_extended_acl'] = 'HTTP је блокиран проширеном ACL листом';
$string['starter_icmp_ping_permitted'] = 'ICMP ping је дозвољен';
$string['starter_inter_vlan_ping_pc1_pc2'] = 'Inter-VLAN ping PC1 -> PC2';
$string['starter_ipv6_ping_pc1_pc2'] = 'IPv6 ping PC1 -> PC2';
$string['starter_ipv6_ping_pc1_pc2_over_ospfv3'] = 'IPv6 ping PC1 -> PC2 преко OSPFv3';
$string['starter_lap_gets_an_address_over_wi_fi'] = 'LAP добија адресу преко Wi-Fi мреже';
$string['starter_lap_uses_the_repeater_ap2'] = 'LAP користи репетитор AP2';
$string['starter_laptop1_associated_with_wifi_ap'] = 'Laptop1 је повезан са WiFi-AP';
$string['starter_laptop1_gets_dhcp_lease_over_wi_fi'] = 'Laptop1 добија DHCP закуп преко Wi-Fi мреже';
$string['starter_laptop1_reaches_web_portal'] = 'Laptop1 стиже до веб портала';
$string['starter_loop_free_l2_connectivity'] = 'L2 повезаност без петљи';
$string['starter_mx_record_of_skola_rs_points_to_mail'] = 'MX запис домена skola.rs показује на mail.skola.rs';
$string['starter_non_overlapping_vlsm_allocation_inside_192_168_10'] = 'VLSM расподела без преклапања унутар 192.168.10.0/24';
$string['starter_optical_fiber_between_the_buildings'] = 'Оптичко влакно између зграда';
$string['starter_ospf_prefers_gigabit_path_via_r2'] = 'OSPF бира Гигабит путању преко R2';
$string['starter_pat_is_configured_on_r1'] = 'PAT је подешен на R1';
$string['starter_pc1_cable_is_straight_through_t568b'] = 'Кабл рачунара PC1 је прав T568B';
$string['starter_pc1_does_not_see_the_vm_behind_nat'] = 'PC1 не види VM иза NAT-а';
$string['starter_pc1_gets_a_page_through_the_proxy'] = 'PC1 добија страницу преко проксија';
$string['starter_pc1_gets_an_address'] = 'PC1 добија адресу';
$string['starter_pc1_gets_dhcp_lease_via_relay'] = 'PC1 добија DHCP закуп преко релаy-а';
$string['starter_pc1_opens_blog_skola_rs'] = 'PC1 отвара blog.skola.rs';
$string['starter_pc1_opens_the_school_site'] = 'PC1 отвара сајт школе';
$string['starter_pc1_opens_the_web_page_over_tcp'] = 'PC1 отвара веб страницу преко TCP-а';
$string['starter_pc1_opens_the_web_server_of_the_vm'] = 'PC1 отвара веб сервер виртуелне машине';
$string['starter_pc1_opens_the_web_server_through_the_host'] = 'PC1 отвара веб сервер преко домаћина';
$string['starter_pc1_opens_web2_through_the_host'] = 'PC1 отвара web2 преко домаћина';
$string['starter_pc1_opens_www_skola_rs'] = 'PC1 отвара www.skola.rs';
$string['starter_pc1_pings_pc2'] = 'PC1 пингује PC2';
$string['starter_pc1_pings_pc2_across_etherchannel'] = 'PC1 пингује PC2 преко EtherChannel-а';
$string['starter_pc1_pings_pc2_in_vlan_10'] = 'PC1 пингује PC2 у VLAN-у 10';
$string['starter_pc1_pings_pc2_via_ripv2'] = 'PC1 пингује PC2 преко RIPv2';
$string['starter_pc1_pings_pc3'] = 'PC1 пингује PC3';
$string['starter_pc1_pings_pc3_over_eigrp_routes'] = 'PC1 пингује PC3 преко EIGRP рута';
$string['starter_pc1_reaches_coresrv_through_the_vrrp_gateway'] = 'PC1 стиже до CoreSrv преко VRRP гејтвеја';
$string['starter_pc1_reaches_coresrv_via_vip'] = 'PC1 стиже до CoreSrv преко VIP адресе';
$string['starter_pc1_reaches_isp'] = 'PC1 стиже до ISP-а';
$string['starter_pc1_reaches_opsserver'] = 'PC1 стиже до OpsServer';
$string['starter_pc1_reaches_r2_through_both_switches'] = 'PC1 стиже до R2 кроз оба свича';
$string['starter_pc1_reaches_the_isp_through_pat'] = 'PC1 стиже до ISP-а преко PAT-а';
$string['starter_pc1_reaches_the_mail_server'] = 'PC1 стиже до мејл сервера';
$string['starter_pc1_reaches_the_provider'] = 'PC1 стиже до провајдера';
$string['starter_pc1_reaches_the_server_behind_the_router'] = 'PC1 стиже до сервера иза рутера';
$string['starter_pc1_resolves_mail_skola_rs'] = 'PC1 разрешава mail.skola.rs';
$string['starter_pc1_resolves_the_name_over_udp'] = 'PC1 разрешава име преко UDP-а';
$string['starter_pc1_resolves_www_skola_rs_through_the_resolver'] = 'PC1 разрешава www.skola.rs преко ресолвера';
$string['starter_pc1_sees_the_bridged_vm'] = 'PC1 види VM у бридге режиму';
$string['starter_pc1_still_reaches_the_gateway'] = 'PC1 и даље стиже до гејтвеја';
$string['starter_pc2_gets_an_address'] = 'PC2 добија адресу';
$string['starter_pc_a1_has_a_private_class_a_address'] = 'PC-A1 има приватну адресу класе А';
$string['starter_pc_a_pings_pc_b'] = 'PC-A пингује PC-B';
$string['starter_pc_as1_reaches_cloudsrv'] = 'PC-AS1 стиже до CloudSrv';
$string['starter_pc_b1_has_a_private_class_b_address'] = 'PC-B1 има приватну адресу класе Б';
$string['starter_pc_c1_has_a_private_class_c_address'] = 'PC-C1 има приватну адресу класе Ц';
$string['starter_port_8080_of_the_host_leads_to_port'] = 'Порт 8080 домаћина води на порт 80 сервера WEB';
$string['starter_r1_establishes_ebgp_peer_with_isp'] = 'R1 успоставља eBGP суседство са ISP-ом';
$string['starter_r1_forms_2_full_ospf_neighbors'] = 'R1 гради 2 FULL OSPF суседа';
$string['starter_r1_g0_0_is_up_with_192_168'] = 'R1 g0/0 је укључен са адресом 192.168.10.1';
$string['starter_r1_g0_1_is_up_with_192_168'] = 'R1 g0/1 је укључен са адресом 192.168.20.1';
$string['starter_r1_is_hsrp_active'] = 'R1 је HSRP Ацтиве';
$string['starter_r1_records_pat_translation'] = 'R1 бележи PAT транслацију';
$string['starter_r1_translates_the_addresses_of_the_cafe'] = 'R1 преводи адресе кафеа';
$string['starter_route_passes_via_r2'] = 'Рута пролази преко R2';
$string['starter_same_vlan_10_connectivity'] = 'Повезаност у истом VLAN-у (10)';
$string['starter_sniffer1_captures_traffic'] = 'Sniffer1 хвата саобраћај';
$string['starter_snooping_trusts_only_the_port_of_the_real'] = 'Сноопинг верује само порту правог сервера';
$string['starter_students_reach_the_internet_through_pat'] = 'Ученици стижу до Интернета преко PAT-а';
$string['starter_svi_inter_vlan_ping'] = 'SVI Inter-VLAN ping';
$string['starter_sw1_is_stp_root_bridge'] = 'SW1 је STP Роот Бридге';
$string['starter_teachers_reach_the_school_server'] = 'Наставници стижу до школског сервера';
$string['starter_the_a_record_of_www_skola_rs_is'] = 'А запис за www.skola.rs је исправљен';
$string['starter_the_access_point_uses_wpa2'] = 'Приступна тачка користи WPA2';
$string['starter_the_admin_pc_reaches_the_server'] = 'Администраторски рачунар стиже до сервера';
$string['starter_the_cable_is_a_crossover_cable'] = 'Кабл је укрштени кабл';
$string['starter_the_class_a_pair_talks'] = 'Пар из класе А комуницира';
$string['starter_the_class_b_pair_talks'] = 'Пар из класе Б комуницира';
$string['starter_the_class_c_pair_talks'] = 'Пар из класе Ц комуницира';
$string['starter_the_client_vm_gets_an_address'] = 'Клијентска VM добија адресу';
$string['starter_the_client_vm_is_on_the_internal_network'] = 'Клијентска VM је у интерној мрежи лаб';
$string['starter_the_ids_of_sw1_is_on'] = 'IDS на SW1 је укључен';
$string['starter_the_internal_vms_see_each_other'] = 'Интерне VM се међусобно виде';
$string['starter_the_laptop_still_reaches_the_server'] = 'Лаптоп и даље стиже до сервера';
$string['starter_the_name_server_of_skola_rs_keeps_the'] = 'Именски сервер домена skola.rs чува MX запис';
$string['starter_the_outside_does_not_reach_the_inside_network'] = 'Спољашња мрежа не стиже до унутрашње мреже';
$string['starter_the_outside_opens_the_web_server_in_the'] = 'Спољашња мрежа отвара веб сервер у DMZ';
$string['starter_the_port_to_the_web_server_is_in'] = 'Порт ка веб серверу је у DMZ';
$string['starter_the_proxy_balances_between_app1_and_app2'] = 'Прокси балансира између APP1 и APP2';
$string['starter_the_proxy_blocks_igre_rs'] = 'Прокси блокира igre.rs';
$string['starter_the_service_answers_100_requests_10_at_a'] = 'Сервис одговара на 100 захтева, по 10 истовремено';
$string['starter_the_student_pc_gets_a_vlan_10_lease'] = 'Ученички рачунар добија закуп из VLAN-а 10';
$string['starter_the_student_pc_is_blocked_by_the_standard'] = 'Ученички рачунар је блокиран стандардном ACL листом';
$string['starter_the_teacher_pc_gets_a_vlan_20_lease'] = 'Наставнички рачунар добија закуп из VLAN-а 20';
$string['starter_the_user_ana_can_list_the_files'] = 'Корисник ана може да излиста фајлове';
$string['starter_the_vm_web_is_bridged'] = 'VM WEB је у бридге режиму';
$string['starter_the_wi_fi_network_is_protected_with_wpa2'] = 'Wi-Fi мрежа је заштићена WPA2 протоколом';
$string['starter_the_wired_pc2_reaches_the_server_through_ap3'] = 'Жични PC2 стиже до сервера преко AP3';
$string['starter_two_26_subnets_of_192_168_50_0'] = 'Две /26 подмреже мреже 192.168.50.0/24';
$string['starter_virtual_host_blog_skola_rs_with_its_documentroot'] = 'Виртуелни хост blog.skola.rs са својим DocumentRoot-ом';
$string['starter_vlan_10_isolated_from_vlan_20'] = 'VLAN 10 је изолован од VLAN-а 20';
$string['starter_vlsm_plan_inside_for_and_hosts'] = 'VLSM план унутар {net:base} за {num:a}, {num:b} и {num:c} хостова';
$string['starter_web1_is_published_on_port_8081'] = 'web1 је објављен на порту 8081';
$string['starter_web2_is_published_on_port_8082'] = 'web2 је објављен на порту 8082';
$string['usecodelabkey'] = 'Користи CodeLab кључ за повезивање';
$string['usecodelabkey_desc'] = 'Када су адреса или тајна runner-а изнад празне, користи се runner чији је кључ за повезивање унет у CodeLab додатку за TinyMCE (tiny_codelab). Предате мреже ученика се тада шаљу том сервису, а провере се рачунају у његова ограничења.';
$string['wiz_cables'] = 'Каблови';
$string['wiz_devices'] = 'Уређаји';
$string['wiz_help1'] = 'Направите мрежу од које ученици крећу. Свака измена се уписује у поље Почетна топологија испод.';
$string['wiz_help2'] = 'Означите шта ученици не смеју да померају, бришу ни поново повезују. Исто можете десним кликом на уређај или кабл на платну.';
$string['wiz_help3'] = 'Тежина теста одређује колики део оцене носи: оцена је збир тежина положених тестова подељен укупном тежином. Тестови се додају у алату за оцењивање испод.';
$string['wiz_load_preset'] = 'Почни поново од изабраног пресета';
$string['wiz_no_tests'] = 'Још нема тестова за оцењивање.';
$string['wiz_none'] = 'Нема.';
$string['wiz_share'] = 'Удео у оцени';
$string['wiz_step1'] = 'Почетна топологија';
$string['wiz_step2'] = 'Закључани делови';
$string['wiz_step3'] = 'Бодови';
$string['wiz_title'] = 'Чаробњак за задатак';
$string['wiz_total'] = 'Укупна тежина';
