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
 * Strings for component 'qtype_netlab', language 'de'.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['allowtopologyedit'] = 'Lernenden erlauben, Geräte und Kabel hinzuzufügen/zu entfernen';
$string['builder_addtest'] = '+ Bewertungstest hinzufügen';
$string['builder_labelplaceholder'] = 'Testbeschreibung';
$string['builder_remove'] = 'Entfernen';
$string['builder_runtests'] = 'Bewertung testen';
$string['builder_togglejson'] = 'Rohes JSON umschalten';
$string['builder_weight'] = 'Gewichtung';
$string['cachedef_grades'] = 'Serverseitig verifizierte NetLab-Runner-Bewertungen';
$string['error_invalidtests'] = 'Die Bewertungsprüfungen müssen ein gültiges JSON-Array sein.';
$string['error_invalidtopology'] = 'Die benutzerdefinierte Starttopologie muss gültiges netlab/v1-JSON mit einem devices-Array sein.';
$string['gradingtests'] = 'Bewertungsprüfungen (JSON)';
$string['initialtopology'] = 'Benutzerdefinierte Starttopologie (netlab/v1 JSON, optional)';
$string['noresponse'] = 'Keine Netzwerkkonfiguration eingereicht';
$string['personalvalues'] = 'Persönliche Werte pro Lernendem: {net:base/22} erzeugt ein zufälliges Netz, {num:hosts:50-200} eine Zufallszahl; verweisen Sie darauf als {net:base}, {num:hosts}, {mask:base} und {host:base+1}. Funktioniert im Fragetext, in der Starttopologie und in den Bewertungsprüfungen.';
$string['pleaseconfigurenetwork'] = 'Bitte arbeiten Sie vor dem Abgeben im Netzwerksimulator.';
$string['pluginname'] = 'NetLab-Netzwerksimulation';
$string['pluginname_help'] = 'Lernende bauen, konfigurieren oder entstören ein interaktives Computernetzwerk (GUI + Network-OS-CLI) und werden automatisch auf Konnektivität, VLSM-Subnetting und Protokollzustand bewertet.';
$string['pluginnameadding'] = 'NetLab-Netzwerksimulationsfrage hinzufügen';
$string['pluginnameediting'] = 'NetLab-Netzwerksimulationsfrage bearbeiten';
$string['pluginnamesummary'] = 'Interaktive Computernetzwerk-Simulationsfrage mit automatischer Bewertung.';
$string['preset'] = 'Basis-Topologievorlage';
$string['preset_acl_http'] = 'Erweiterte ACL (HTTP blockieren, Ping erlauben)';
$string['preset_ap_modes'] = 'Access-Point-Modi: AP, Repeater, Client';
$string['preset_arp_mitm'] = 'ARP-Spoofing und ARP Inspection';
$string['preset_basic_lan'] = 'Einfaches LAN (Switch + 3 PCs)';
$string['preset_cable_choice'] = 'Kabelauswahl: Länge und Störungen';
$string['preset_cable_crossover'] = 'Kabelkonfektionierung: Crossover';
$string['preset_cable_straight'] = 'Kabelkonfektionierung: Straight-Through';
$string['preset_cable_troubleshoot'] = 'Kabeltester: Defektes Kabel finden';
$string['preset_capstone_cafe'] = 'Projekt: Ein Internetcafé';
$string['preset_cdp_lldp'] = 'CDP- und LLDP-Nachbarerkennung';
$string['preset_connect_two_lans'] = 'Zwei LANs über einen Router verbinden';
$string['preset_dhcp_dora'] = 'DHCP: DORA-Nachrichten und eine Reservierung';
$string['preset_dhcp_snooping'] = 'Fremder DHCP-Server und DHCP Snooping';
$string['preset_dhcp_web'] = 'DHCP Relay + DNS + HTTP + ACL';
$string['preset_dns_hierarchy'] = 'DNS-Hierarchie: Root, .rs, skola.rs';
$string['preset_dns_mail_mx'] = 'DNS-MX-Eintrag und E-Mail';
$string['preset_ebgp'] = 'eBGP zwischen zwei autonomen Systemen';
$string['preset_eigrp'] = 'Dynamisches EIGRP-Routing (AS 100)';
$string['preset_email_imap'] = 'Benutzerdienste: IMAP neben POP3';
$string['preset_etherchannel'] = 'EtherChannel (LACP) Link-Aggregation';
$string['preset_file_service_ftp'] = 'Dateidienst: FTP (aktiv und passiv)';
$string['preset_firewall_dmz'] = 'Firewall und DMZ: Nur den Webserver veröffentlichen';
$string['preset_gre'] = 'GRE-Tunnel (Site-to-Site über ISP)';
$string['preset_hsrp'] = 'HSRP-Gateway-Redundanz (Active/Standby)';
$string['preset_http_load_test'] = 'Lasttest eines Webdienstes';
$string['preset_http_vhosts'] = 'Webserver: Virtuelle Hosts und Zugriffsprotokoll';
$string['preset_intervlan'] = 'Klassisches Inter-VLAN-Routing (ein Kabel pro VLAN)';
$string['preset_ipv4_classes'] = 'IPv4-Adressklassen A, B und C';
$string['preset_ipv6'] = 'IPv6 Dual-Stack + NDP + EUI-64';
$string['preset_l3_svi'] = 'L3-Switch Inter-VLAN-Routing (SVI)';
$string['preset_nat_pat'] = 'NAT / PAT Overload zum ISP';
$string['preset_ops_sniffer'] = 'Paket-Sniffer + Syslog + TFTP + E-Mail';
$string['preset_ospf'] = 'OSPFv2 (3 Router)';
$string['preset_ospfv3'] = 'IPv6-Routing: OSPFv3 und SLAAC';
$string['preset_port_scan_ids'] = 'Port-Scanning und ein IDS';
$string['preset_portsec_ssh'] = 'Port Security + SSH-Verwaltung';
$string['preset_proxy_filter'] = 'Ein Proxy-Server, der Domains filtert';
$string['preset_public_private_nat'] = 'Öffentliche und private Adressen: Warum NAT';
$string['preset_reverse_proxy'] = 'Reverse Proxy und Lastverteilung';
$string['preset_ripv2'] = 'Dynamisches RIPv2-Routing (Hop Count)';
$string['preset_roas'] = 'VLAN + Router-on-a-Stick';
$string['preset_school'] = 'Projekt: Kleine Schule (VLAN + DHCP + NAT + ACL)';
$string['preset_static_nat'] = 'Statisches NAT (Webserver hinter dem Router)';
$string['preset_static_routing'] = 'Statisches Routing (2 Router, 3 Netze)';
$string['preset_std_acl'] = 'Standard-ACL (nur der Admin erreicht den Server)';
$string['preset_stp'] = 'STP (802.1D) Schleifenverhinderung';
$string['preset_subnet_fixed'] = 'Subnetting: Feste Maskenlänge';
$string['preset_subnet_vlsm_personal'] = 'Subnetting: VLSM-Plan mit persönlichen Werten';
$string['preset_tcp_handshake'] = 'TCP: Drei-Wege-Handshake';
$string['preset_topology_bus'] = 'Topologie: Bus';
$string['preset_topology_extended_star'] = 'Topologie: Erweiterter Stern';
$string['preset_topology_mesh'] = 'Topologie: Vollvermaschung (Mesh)';
$string['preset_topology_ring'] = 'Topologie: Ring';
$string['preset_topology_star'] = 'Topologie: Stern';
$string['preset_troubleshooting'] = 'Fehlersuche 1 (Router & Gateway)';
$string['preset_troubleshooting_dhcp'] = 'DHCP-Fehlersuche: Relay, Pool und Gateway';
$string['preset_troubleshooting_dns'] = 'DNS-Fehlersuche: Ein falscher Eintrag';
$string['preset_troubleshooting_vlan'] = 'Fehlersuche 2 (VLAN & Trunk)';
$string['preset_udp_dns'] = 'UDP: DNS-Abfrage ohne Handshake';
$string['preset_vlan_trunk'] = 'VLAN + 802.1Q-Trunk (2 Switches)';
$string['preset_vlsm'] = 'VLSM-Subnetting (/26, /27, /30)';
$string['preset_vm_bridged_service'] = 'VM-Fehlersuche: Ein Webserver, den das LAN nicht sieht';
$string['preset_vm_internal_lab'] = 'VMs verbinden: Ein internes Netzwerk mit DHCP';
$string['preset_vm_nat_forward'] = 'Eine VM hinter NAT: Portweiterleitung';
$string['preset_vm_network_modes'] = 'Virtuelle Maschinen: Netzwerkmodi';
$string['preset_vm_vs_container'] = 'VMs und Container: Gemeinsamer Kernel und Port-Mapping';
$string['preset_vrrp'] = 'VRRP-Gateway-Redundanz (Master/Backup)';
$string['preset_wifi'] = 'WLAN (WPA2-PSK) + DHCP + Webserver';
$string['preset_wifi_hardening'] = 'WLAN absichern: WEP, versteckte SSID, MAC-Filter';
$string['privacy:metadata'] = 'Der Fragetyp NetLab speichert keine personenbezogenen Daten außerhalb standardmäßiger Moodle-Frageversuche.';
$string['privacy:metadata:runner'] = 'Wenn ein CodeLab-Runner zur Prüfungsverifikation eingerichtet ist oder der Verbindungsschlüssel von CodeLab genutzt wird, wird das eingereichte Topologie-JSON zur deterministischen Bewertung dorthin gesendet.';
$string['privacy:metadata:runner:site'] = 'Eine kurze Kennung der Moodle-Website, abgeleitet aus ihrer Adresse oder aus dem Verbindungsschlüssel.';
$string['privacy:metadata:runner:topology'] = 'Das eingereichte NetLab-Topologie-JSON.';
$string['runnersecret'] = 'Gemeinsames Runner-Geheimnis';
$string['runnersecret_desc'] = 'HMAC-SHA256-Geheimnis, das mit dem CodeLab-Runner-Dienst geteilt wird.';
$string['runnertimeout'] = 'Runner-Zeitlimit (Sekunden)';
$string['runnertimeout_desc'] = 'Maximale Wartezeit in Sekunden für den serverseitigen NetLab-Runner.';
$string['runnerurl'] = 'CodeLab-Runner-URL (optional)';
$string['runnerurl_desc'] = 'Adresse eines CodeLab-Runners 0.45.0 oder neuer (POST /netlab/grade). Er simuliert das eingereichte Netzwerk auf dem Server, sodass Ping, Routing und andere dynamische Prüfungen nicht vom Browser der Lernenden abhängen. Antwortet der Runner nicht, werden die Browser-Ergebnisse verwendet. Leer lassen, um nur diese zu nutzen (außer der Verbindungsschlüssel unten ist aktiv).';
$string['starter_192_168_1_200_is_reserved_for_pc2'] = '192.168.1.200 ist für PC2 reserviert';
$string['starter_a_scan_of_the_server_is_detected'] = 'Ein Scan des Servers wird erkannt';
$string['starter_a_shielded_or_optical_cable_next_to_the'] = 'Ein geschirmtes oder optisches Kabel neben den Motoren';
$string['starter_adminpc_authenticates_via_ssh'] = 'AdminPC authentifiziert sich über SSH';
$string['starter_arp_inspection_is_on'] = 'ARP Inspection ist eingeschaltet';
$string['starter_arp_spoofing_of_pc1_fails'] = 'ARP-Spoofing gegen PC1 schlägt fehl';
$string['starter_assign_sw2_fa0_1_to_vlan_10'] = 'SW2 fa0/1 dem VLAN 10 zuweisen';
$string['starter_dns_resolves_www_tsp_edu_rs'] = 'DNS löst www.tsp.edu.rs auf';
$string['starter_domaci_txt_is_uploaded_to_the_ftp_server'] = 'domaci.txt ist auf den FTP-Server hochgeladen';
$string['starter_enable_r1_g0_1'] = 'R1 g0/1 aktivieren';
$string['starter_enable_trunk_sw2_g0_1'] = 'Trunk auf SW2 g0/1 aktivieren';
$string['starter_ext_opens_the_web_server_through_static_nat'] = 'EXT öffnet den Webserver über statisches NAT';
$string['starter_hq_pc_pings_branch_pc_through_gre_tunnel0'] = 'HQ-PC pingt Branch-PC durch GRE Tunnel0';
$string['starter_http_200_ok_from_webserver'] = 'HTTP 200 OK vom WebServer';
$string['starter_http_blocked_by_extended_acl'] = 'HTTP durch erweiterte ACL blockiert';
$string['starter_icmp_ping_permitted'] = 'ICMP-Ping erlaubt';
$string['starter_inter_vlan_ping_pc1_pc2'] = 'Inter-VLAN-Ping PC1 -> PC2';
$string['starter_ipv6_ping_pc1_pc2'] = 'IPv6-Ping PC1 -> PC2';
$string['starter_ipv6_ping_pc1_pc2_over_ospfv3'] = 'IPv6-Ping PC1 -> PC2 über OSPFv3';
$string['starter_lap_gets_an_address_over_wi_fi'] = 'LAP erhält eine Adresse über WLAN';
$string['starter_lap_uses_the_repeater_ap2'] = 'LAP nutzt den Repeater AP2';
$string['starter_laptop1_associated_with_wifi_ap'] = 'Laptop1 mit WiFi-AP verbunden';
$string['starter_laptop1_gets_dhcp_lease_over_wi_fi'] = 'Laptop1 erhält DHCP-Lease über WLAN';
$string['starter_laptop1_reaches_web_portal'] = 'Laptop1 erreicht das Webportal';
$string['starter_loop_free_l2_connectivity'] = 'Schleifenfreie L2-Konnektivität';
$string['starter_mx_record_of_skola_rs_points_to_mail'] = 'MX-Eintrag von skola.rs zeigt auf mail.skola.rs';
$string['starter_non_overlapping_vlsm_allocation_inside_192_168_10'] = 'Überschneidungsfreie VLSM-Zuweisung in 192.168.10.0/24';
$string['starter_optical_fiber_between_the_buildings'] = 'Glasfaser zwischen den Gebäuden';
$string['starter_ospf_prefers_gigabit_path_via_r2'] = 'OSPF bevorzugt den Gigabit-Pfad über R2';
$string['starter_pat_is_configured_on_r1'] = 'PAT ist auf R1 konfiguriert';
$string['starter_pc1_cable_is_straight_through_t568b'] = 'Das Kabel von PC1 ist Straight-Through T568B';
$string['starter_pc1_does_not_see_the_vm_behind_nat'] = 'PC1 sieht die VM hinter NAT nicht';
$string['starter_pc1_gets_a_page_through_the_proxy'] = 'PC1 ruft eine Seite über den Proxy ab';
$string['starter_pc1_gets_an_address'] = 'PC1 erhält eine Adresse';
$string['starter_pc1_gets_dhcp_lease_via_relay'] = 'PC1 erhält DHCP-Lease über Relay';
$string['starter_pc1_opens_blog_skola_rs'] = 'PC1 öffnet blog.skola.rs';
$string['starter_pc1_opens_the_school_site'] = 'PC1 öffnet die Schulwebsite';
$string['starter_pc1_opens_the_web_page_over_tcp'] = 'PC1 öffnet die Webseite über TCP';
$string['starter_pc1_opens_the_web_server_of_the_vm'] = 'PC1 öffnet den Webserver der VM';
$string['starter_pc1_opens_the_web_server_through_the_host'] = 'PC1 öffnet den Webserver über den Host';
$string['starter_pc1_opens_web2_through_the_host'] = 'PC1 öffnet web2 über den Host';
$string['starter_pc1_opens_www_skola_rs'] = 'PC1 öffnet www.skola.rs';
$string['starter_pc1_pings_pc2'] = 'PC1 pingt PC2';
$string['starter_pc1_pings_pc2_across_etherchannel'] = 'PC1 pingt PC2 über EtherChannel';
$string['starter_pc1_pings_pc2_in_vlan_10'] = 'PC1 pingt PC2 in VLAN 10';
$string['starter_pc1_pings_pc2_via_ripv2'] = 'PC1 pingt PC2 über RIPv2';
$string['starter_pc1_pings_pc3'] = 'PC1 pingt PC3';
$string['starter_pc1_pings_pc3_over_eigrp_routes'] = 'PC1 pingt PC3 über EIGRP-Routen';
$string['starter_pc1_reaches_coresrv_through_the_vrrp_gateway'] = 'PC1 erreicht CoreSrv über das VRRP-Gateway';
$string['starter_pc1_reaches_coresrv_via_vip'] = 'PC1 erreicht CoreSrv über VIP';
$string['starter_pc1_reaches_isp'] = 'PC1 erreicht den ISP';
$string['starter_pc1_reaches_opsserver'] = 'PC1 erreicht OpsServer';
$string['starter_pc1_reaches_r2_through_both_switches'] = 'PC1 erreicht R2 über beide Switches';
$string['starter_pc1_reaches_the_isp_through_pat'] = 'PC1 erreicht den ISP über PAT';
$string['starter_pc1_reaches_the_mail_server'] = 'PC1 erreicht den Mailserver';
$string['starter_pc1_reaches_the_provider'] = 'PC1 erreicht den Provider';
$string['starter_pc1_reaches_the_server_behind_the_router'] = 'PC1 erreicht den Server hinter dem Router';
$string['starter_pc1_resolves_mail_skola_rs'] = 'PC1 löst mail.skola.rs auf';
$string['starter_pc1_resolves_the_name_over_udp'] = 'PC1 löst den Namen über UDP auf';
$string['starter_pc1_resolves_www_skola_rs_through_the_resolver'] = 'PC1 löst www.skola.rs über den Resolver auf';
$string['starter_pc1_sees_the_bridged_vm'] = 'PC1 sieht die VM im Bridge-Modus';
$string['starter_pc1_still_reaches_the_gateway'] = 'PC1 erreicht das Gateway weiterhin';
$string['starter_pc2_gets_an_address'] = 'PC2 erhält eine Adresse';
$string['starter_pc_a1_has_a_private_class_a_address'] = 'PC-A1 hat eine private Klasse-A-Adresse';
$string['starter_pc_a_pings_pc_b'] = 'PC-A pingt PC-B';
$string['starter_pc_as1_reaches_cloudsrv'] = 'PC-AS1 erreicht CloudSrv';
$string['starter_pc_b1_has_a_private_class_b_address'] = 'PC-B1 hat eine private Klasse-B-Adresse';
$string['starter_pc_c1_has_a_private_class_c_address'] = 'PC-C1 hat eine private Klasse-C-Adresse';
$string['starter_port_8080_of_the_host_leads_to_port'] = 'Port 8080 des Hosts führt zu Port 80 von WEB';
$string['starter_r1_establishes_ebgp_peer_with_isp'] = 'R1 baut eBGP-Peering mit dem ISP auf';
$string['starter_r1_forms_2_full_ospf_neighbors'] = 'R1 bildet 2 FULL-OSPF-Nachbarn';
$string['starter_r1_g0_0_is_up_with_192_168'] = 'R1 g0/0 ist aktiv mit 192.168.10.1';
$string['starter_r1_g0_1_is_up_with_192_168'] = 'R1 g0/1 ist aktiv mit 192.168.20.1';
$string['starter_r1_is_hsrp_active'] = 'R1 ist HSRP Active';
$string['starter_r1_records_pat_translation'] = 'R1 protokolliert die PAT-Übersetzung';
$string['starter_r1_translates_the_addresses_of_the_cafe'] = 'R1 übersetzt die Adressen des Cafés';
$string['starter_route_passes_via_r2'] = 'Route führt über R2';
$string['starter_same_vlan_10_connectivity'] = 'Konnektivität innerhalb von VLAN 10';
$string['starter_sniffer1_captures_traffic'] = 'Sniffer1 zeichnet Datenverkehr auf';
$string['starter_snooping_trusts_only_the_port_of_the_real'] = 'Snooping vertraut nur dem Port des echten Servers';
$string['starter_students_reach_the_internet_through_pat'] = 'Schüler erreichen das Internet über PAT';
$string['starter_svi_inter_vlan_ping'] = 'SVI-Inter-VLAN-Ping';
$string['starter_sw1_is_stp_root_bridge'] = 'SW1 ist STP Root Bridge';
$string['starter_teachers_reach_the_school_server'] = 'Lehrkräfte erreichen den Schulserver';
$string['starter_the_a_record_of_www_skola_rs_is'] = 'Der A-Eintrag von www.skola.rs ist korrigiert';
$string['starter_the_access_point_uses_wpa2'] = 'Der Access Point verwendet WPA2';
$string['starter_the_admin_pc_reaches_the_server'] = 'Der Admin-PC erreicht den Server';
$string['starter_the_cable_is_a_crossover_cable'] = 'Das Kabel ist ein Crossover-Kabel';
$string['starter_the_class_a_pair_talks'] = 'Das Klasse-A-Paar kommuniziert';
$string['starter_the_class_b_pair_talks'] = 'Das Klasse-B-Paar kommuniziert';
$string['starter_the_class_c_pair_talks'] = 'Das Klasse-C-Paar kommuniziert';
$string['starter_the_client_vm_gets_an_address'] = 'Die Client-VM erhält eine Adresse';
$string['starter_the_client_vm_is_on_the_internal_network'] = 'Die Client-VM befindet sich im internen Netz lab';
$string['starter_the_ids_of_sw1_is_on'] = 'Das IDS von SW1 ist eingeschaltet';
$string['starter_the_internal_vms_see_each_other'] = 'Die internen VMs sehen einander';
$string['starter_the_laptop_still_reaches_the_server'] = 'Der Laptop erreicht den Server weiterhin';
$string['starter_the_name_server_of_skola_rs_keeps_the'] = 'Der Nameserver von skola.rs behält den MX-Eintrag';
$string['starter_the_outside_does_not_reach_the_inside_network'] = 'Von außen ist das interne Netz nicht erreichbar';
$string['starter_the_outside_opens_the_web_server_in_the'] = 'Von außen ist der Webserver in der DMZ erreichbar';
$string['starter_the_port_to_the_web_server_is_in'] = 'Der Port zum Webserver liegt in der DMZ';
$string['starter_the_proxy_balances_between_app1_and_app2'] = 'Der Proxy verteilt die Last zwischen APP1 und APP2';
$string['starter_the_proxy_blocks_igre_rs'] = 'Der Proxy blockiert igre.rs';
$string['starter_the_service_answers_100_requests_10_at_a'] = 'Der Dienst beantwortet 100 Anfragen, jeweils 10 gleichzeitig';
$string['starter_the_student_pc_gets_a_vlan_10_lease'] = 'Der Schüler-PC erhält ein VLAN-10-Lease';
$string['starter_the_student_pc_is_blocked_by_the_standard'] = 'Der Schüler-PC wird durch die Standard-ACL blockiert';
$string['starter_the_teacher_pc_gets_a_vlan_20_lease'] = 'Der Lehrer-PC erhält ein VLAN-20-Lease';
$string['starter_the_user_ana_can_list_the_files'] = 'Die Benutzerin ana kann die Dateien auflisten';
$string['starter_the_vm_web_is_bridged'] = 'Die VM WEB läuft im Bridge-Modus';
$string['starter_the_wi_fi_network_is_protected_with_wpa2'] = 'Das WLAN ist mit WPA2 geschützt';
$string['starter_the_wired_pc2_reaches_the_server_through_ap3'] = 'Der verkabelte PC2 erreicht den Server über AP3';
$string['starter_two_26_subnets_of_192_168_50_0'] = 'Zwei /26-Subnetze von 192.168.50.0/24';
$string['starter_virtual_host_blog_skola_rs_with_its_documentroot'] = 'Virtueller Host blog.skola.rs mit eigenem DocumentRoot';
$string['starter_vlan_10_isolated_from_vlan_20'] = 'VLAN 10 von VLAN 20 isoliert';
$string['starter_vlsm_plan_inside_for_and_hosts'] = 'VLSM-Plan in {net:base} für {num:a}, {num:b} und {num:c} Hosts';
$string['starter_web1_is_published_on_port_8081'] = 'web1 ist auf Port 8081 veröffentlicht';
$string['starter_web2_is_published_on_port_8082'] = 'web2 ist auf Port 8082 veröffentlicht';
$string['usecodelabkey'] = 'Verbindungsschlüssel von CodeLab verwenden';
$string['usecodelabkey_desc'] = 'Wenn Runner-URL oder Geheimnis oben leer sind, wird der gehostete Runner verwendet, dessen Verbindungsschlüssel im CodeLab-Plugin für TinyMCE (tiny_codelab) gesetzt ist. Die eingereichten Netzwerke der Lernenden werden dann an diesen Dienst gesendet und die Prüfungen zählen gegen dessen Kontingent.';
$string['wiz_cables'] = 'Kabel';
$string['wiz_devices'] = 'Geräte';
$string['wiz_help1'] = 'Bauen Sie das Netzwerk auf, mit dem Lernende starten. Jede Änderung wird unten in das Feld Starttopologie geschrieben.';
$string['wiz_help2'] = 'Markieren Sie, was Lernende nicht verschieben, löschen oder umverkabeln dürfen. Sie können Geräte oder Kabel auch auf der Zeichenfläche rechtsklicken.';
$string['wiz_help3'] = 'Die Gewichtung eines Tests bestimmt seinen Anteil an der Note: Die Note ist die Summe der Gewichte bestandener Tests geteilt durch das Gesamtgewicht. Tests werden im Test-Builder unten hinzugefügt.';
$string['wiz_load_preset'] = 'Erneut mit der gewählten Vorlage starten';
$string['wiz_no_tests'] = 'Noch keine Bewertungstests.';
$string['wiz_none'] = 'Keine.';
$string['wiz_share'] = 'Anteil an der Note';
$string['wiz_step1'] = 'Starttopologie';
$string['wiz_step2'] = 'Gesperrte Teile';
$string['wiz_step3'] = 'Punkte';
$string['wiz_title'] = 'Aufgaben-Assistent';
$string['wiz_total'] = 'Gesamtgewicht';
