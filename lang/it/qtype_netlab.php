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
 * Strings for component 'qtype_netlab', language 'it'.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['allowtopologyedit'] = 'Consenti agli studenti di aggiungere/rimuovere dispositivi e cavi';
$string['builder_addtest'] = '+ Aggiungi test di valutazione';
$string['builder_labelplaceholder'] = 'Descrizione del test';
$string['builder_remove'] = 'Rimuovi';
$string['builder_runtests'] = 'Testa valutazione';
$string['builder_togglejson'] = 'Mostra/nascondi JSON grezzo';
$string['builder_weight'] = 'Peso';
$string['cachedef_grades'] = 'Valutazioni NetLab verificate dal runner server';
$string['error_invalidtests'] = 'Le asserzioni di valutazione devono essere un array JSON valido.';
$string['error_invalidtopology'] = 'La topologia iniziale personalizzata deve essere un JSON netlab/v1 valido con un array devices.';
$string['gradingtests'] = 'Asserzioni di valutazione (JSON)';
$string['initialtopology'] = 'Topologia iniziale personalizzata (netlab/v1 JSON, facoltativa)';
$string['noresponse'] = 'Nessuna configurazione di rete inviata';
$string['personalvalues'] = 'Valori personali per studente: {net:base/22} genera una rete casuale, {num:hosts:50-200} un numero casuale; richiamali come {net:base}, {num:hosts}, {mask:base} e {host:base+1}. Funzionano nel testo della domanda, nella topologia iniziale e nelle asserzioni di valutazione.';
$string['pleaseconfigurenetwork'] = 'Interagisci con il simulatore di rete prima di inviare.';
$string['pluginname'] = 'Simulazione di rete NetLab';
$string['pluginname_help'] = 'Gli studenti costruiscono, configurano o diagnosticano una rete informatica interattiva (GUI + CLI di sistema operativo di rete) e vengono valutati automaticamente su connettività, subnetting VLSM e stato dei protocolli.';
$string['pluginnameadding'] = 'Aggiunta di una domanda di simulazione di rete NetLab';
$string['pluginnameediting'] = 'Modifica di una domanda di simulazione di rete NetLab';
$string['pluginnamesummary'] = 'Domanda interattiva di simulazione di reti informatiche con valutazione automatica.';
$string['preset'] = 'Modello di topologia di base';
$string['preset_acl_http'] = 'ACL estesa (blocca HTTP, consenti Ping)';
$string['preset_ap_modes'] = 'Modalità Access Point: AP, Ripetitore, Client';
$string['preset_arp_mitm'] = 'ARP Spoofing e ispezione ARP';
$string['preset_basic_lan'] = 'LAN di base (Switch + 3 PC)';
$string['preset_cable_choice'] = 'Scelta del cavo: lunghezza e interferenze';
$string['preset_cable_crossover'] = 'Realizzazione cavo: incrociato (Crossover)';
$string['preset_cable_straight'] = 'Realizzazione cavo: dritto (Straight-Through)';
$string['preset_cable_troubleshoot'] = 'Tester cavi: trova il cavo difettoso';
$string['preset_capstone_cafe'] = 'Progetto: un internet café';
$string['preset_cdp_lldp'] = 'Scoperta dei vicini CDP e LLDP';
$string['preset_connect_two_lans'] = 'Collega due LAN con un router';
$string['preset_dhcp_dora'] = 'DHCP: messaggi DORA e prenotazione';
$string['preset_dhcp_snooping'] = 'Server DHCP non autorizzato e DHCP Snooping';
$string['preset_dhcp_web'] = 'DHCP Relay + DNS + HTTP + ACL';
$string['preset_dns_hierarchy'] = 'Gerarchia DNS: root, .rs, skola.rs';
$string['preset_dns_mail_mx'] = 'Record DNS MX e posta elettronica';
$string['preset_ebgp'] = 'eBGP tra due sistemi autonomi';
$string['preset_eigrp'] = 'Routing dinamico EIGRP (AS 100)';
$string['preset_email_imap'] = 'Servizi utente: IMAP accanto a POP3';
$string['preset_etherchannel'] = 'Aggregazione di collegamenti EtherChannel (LACP)';
$string['preset_file_service_ftp'] = 'Servizio file: FTP (attivo e passivo)';
$string['preset_firewall_dmz'] = 'Firewall e DMZ: pubblica solo il server web';
$string['preset_gre'] = 'Tunnel GRE (site-to-site su ISP)';
$string['preset_hsrp'] = 'Ridondanza gateway HSRP (Active/Standby)';
$string['preset_http_load_test'] = 'Test di carico di un servizio web';
$string['preset_http_vhosts'] = 'Server web: host virtuali e log degli accessi';
$string['preset_intervlan'] = 'Routing Inter-VLAN tradizionale (un cavo per VLAN)';
$string['preset_ipv4_classes'] = 'Classi di indirizzi IPv4 A, B e C';
$string['preset_ipv6'] = 'IPv6 Dual-Stack + NDP + EUI-64';
$string['preset_l3_svi'] = 'Routing Inter-VLAN su switch L3 (SVI)';
$string['preset_nat_pat'] = 'NAT / PAT Overload verso l\'ISP';
$string['preset_ops_sniffer'] = 'Packet Sniffer + Syslog + TFTP + Email';
$string['preset_ospf'] = 'OSPFv2 (3 router)';
$string['preset_ospfv3'] = 'Routing IPv6: OSPFv3 e SLAAC';
$string['preset_port_scan_ids'] = 'Scansione porte e IDS';
$string['preset_portsec_ssh'] = 'Port Security + gestione SSH';
$string['preset_proxy_filter'] = 'Un server proxy che filtra i domini';
$string['preset_public_private_nat'] = 'Indirizzi pubblici e privati: perché il NAT';
$string['preset_reverse_proxy'] = 'Reverse Proxy e bilanciamento del carico';
$string['preset_ripv2'] = 'Routing dinamico RIPv2 (conteggio salti)';
$string['preset_roas'] = 'VLAN + Router-on-a-Stick';
$string['preset_school'] = 'Progetto: piccola scuola (VLAN + DHCP + NAT + ACL)';
$string['preset_static_nat'] = 'NAT statico (server web dietro il router)';
$string['preset_static_routing'] = 'Routing statico (2 router, 3 reti)';
$string['preset_std_acl'] = 'ACL standard (solo l\'amministratore raggiunge il server)';
$string['preset_stp'] = 'STP (802.1D) prevenzione dei loop';
$string['preset_subnet_fixed'] = 'Subnetting: maschera a lunghezza fissa';
$string['preset_subnet_vlsm_personal'] = 'Subnetting: piano VLSM con valori personali';
$string['preset_tcp_handshake'] = 'TCP: stretta di mano a tre vie';
$string['preset_topology_bus'] = 'Topologia: bus';
$string['preset_topology_extended_star'] = 'Topologia: stella estesa';
$string['preset_topology_mesh'] = 'Topologia: maglia completa';
$string['preset_topology_ring'] = 'Topologia: anello';
$string['preset_topology_star'] = 'Topologia: stella';
$string['preset_troubleshooting'] = 'Risoluzione problemi 1 (Router e gateway)';
$string['preset_troubleshooting_dhcp'] = 'Risoluzione problemi DHCP: Relay, pool e gateway';
$string['preset_troubleshooting_dns'] = 'Risoluzione problemi DNS: un record errato';
$string['preset_troubleshooting_vlan'] = 'Risoluzione problemi 2 (VLAN e Trunk)';
$string['preset_udp_dns'] = 'UDP: query DNS senza handshake';
$string['preset_vlan_trunk'] = 'VLAN + Trunk 802.1Q (2 switch)';
$string['preset_vlsm'] = 'Subnetting VLSM (/26, /27, /30)';
$string['preset_vm_bridged_service'] = 'Diagnosi VM: un server web che la LAN non vede';
$string['preset_vm_internal_lab'] = 'Collegare VM: una rete interna con DHCP';
$string['preset_vm_nat_forward'] = 'Una VM dietro NAT: inoltro porte';
$string['preset_vm_network_modes'] = 'Macchine virtuali: modalità di rete';
$string['preset_vm_vs_container'] = 'VM e container: kernel condiviso e mappatura porte';
$string['preset_vrrp'] = 'Ridondanza gateway VRRP (Master/Backup)';
$string['preset_wifi'] = 'Wi-Fi (WPA2-PSK) + DHCP + server web';
$string['preset_wifi_hardening'] = 'Protezione rete wireless: WEP, SSID nascosto, filtro MAC';
$string['privacy:metadata'] = 'Il tipo di domanda NetLab non memorizza alcun dato personale al di fuori dei normali tentativi di domanda di Moodle.';
$string['privacy:metadata:runner'] = 'Quando un CodeLab Runner è configurato per la verifica d\'esame o si utilizza la chiave di connessione CodeLab, il JSON della topologia inviata viene trasmesso per la valutazione deterministica.';
$string['privacy:metadata:runner:site'] = 'Un breve identificativo del sito Moodle, ricavato dal suo indirizzo o indicato nella chiave di connessione.';
$string['privacy:metadata:runner:topology'] = 'Il JSON della topologia NetLab inviata.';
$string['runnersecret'] = 'Segreto condiviso del runner';
$string['runnersecret_desc'] = 'Segreto HMAC-SHA256 condiviso con il servizio CodeLab Runner.';
$string['runnertimeout'] = 'Timeout del runner (secondi)';
$string['runnertimeout_desc'] = 'Tempo massimo in secondi di attesa per il runner NetLab lato server.';
$string['runnerurl'] = 'URL del CodeLab Runner (facoltativo)';
$string['runnerurl_desc'] = 'Indirizzo di un CodeLab Runner 0.45.0 o successivo (POST /netlab/grade). Simula la rete inviata sul server, così ping, routing e altri controlli dinamici non dipendono dal browser dello studente. Se il runner non risponde, vengono usati i risultati del browser. Lascia vuoto per usare solo quelli, salvo uso della chiave di connessione CodeLab (sotto).';
$string['starter_192_168_1_200_is_reserved_for_pc2'] = '192.168.1.200 è riservato per PC2';
$string['starter_a_scan_of_the_server_is_detected'] = 'Viene rilevata una scansione del server';
$string['starter_a_shielded_or_optical_cable_next_to_the'] = 'Un cavo schermato o ottico vicino ai motori';
$string['starter_adminpc_authenticates_via_ssh'] = 'AdminPC si autentica tramite SSH';
$string['starter_arp_inspection_is_on'] = 'L\'ispezione ARP è attiva';
$string['starter_arp_spoofing_of_pc1_fails'] = 'L\'ARP spoofing verso PC1 fallisce';
$string['starter_assign_sw2_fa0_1_to_vlan_10'] = 'Assegna SW2 fa0/1 alla VLAN 10';
$string['starter_dns_resolves_www_tsp_edu_rs'] = 'DNS risolve www.tsp.edu.rs';
$string['starter_domaci_txt_is_uploaded_to_the_ftp_server'] = 'domaci.txt è caricato sul server FTP';
$string['starter_enable_r1_g0_1'] = 'Abilita R1 g0/1';
$string['starter_enable_trunk_sw2_g0_1'] = 'Abilita il trunk su SW2 g0/1';
$string['starter_ext_opens_the_web_server_through_static_nat'] = 'EXT apre il server web tramite NAT statico';
$string['starter_hq_pc_pings_branch_pc_through_gre_tunnel0'] = 'HQ-PC effettua ping verso Branch-PC tramite GRE Tunnel0';
$string['starter_http_200_ok_from_webserver'] = 'HTTP 200 OK da WebServer';
$string['starter_http_blocked_by_extended_acl'] = 'HTTP bloccato dall\'ACL estesa';
$string['starter_icmp_ping_permitted'] = 'Ping ICMP consentito';
$string['starter_inter_vlan_ping_pc1_pc2'] = 'Ping Inter-VLAN PC1 -> PC2';
$string['starter_ipv6_ping_pc1_pc2'] = 'Ping IPv6 PC1 -> PC2';
$string['starter_ipv6_ping_pc1_pc2_over_ospfv3'] = 'Ping IPv6 PC1 -> PC2 su OSPFv3';
$string['starter_lap_gets_an_address_over_wi_fi'] = 'LAP ottiene un indirizzo via Wi-Fi';
$string['starter_lap_uses_the_repeater_ap2'] = 'LAP usa il ripetitore AP2';
$string['starter_laptop1_associated_with_wifi_ap'] = 'Laptop1 associato a WiFi-AP';
$string['starter_laptop1_gets_dhcp_lease_over_wi_fi'] = 'Laptop1 ottiene lease DHCP via Wi-Fi';
$string['starter_laptop1_reaches_web_portal'] = 'Laptop1 raggiunge il portale web';
$string['starter_loop_free_l2_connectivity'] = 'Connettività L2 priva di loop';
$string['starter_mx_record_of_skola_rs_points_to_mail'] = 'Il record MX di skola.rs punta a mail.skola.rs';
$string['starter_non_overlapping_vlsm_allocation_inside_192_168_10'] = 'Allocazione VLSM senza sovrapposizioni in 192.168.10.0/24';
$string['starter_optical_fiber_between_the_buildings'] = 'Fibra ottica tra gli edifici';
$string['starter_ospf_prefers_gigabit_path_via_r2'] = 'OSPF preferisce il percorso Gigabit via R2';
$string['starter_pat_is_configured_on_r1'] = 'PAT è configurato su R1';
$string['starter_pc1_cable_is_straight_through_t568b'] = 'Il cavo di PC1 è dritto T568B';
$string['starter_pc1_does_not_see_the_vm_behind_nat'] = 'PC1 non vede la VM dietro NAT';
$string['starter_pc1_gets_a_page_through_the_proxy'] = 'PC1 ottiene una pagina tramite il proxy';
$string['starter_pc1_gets_an_address'] = 'PC1 ottiene un indirizzo';
$string['starter_pc1_gets_dhcp_lease_via_relay'] = 'PC1 ottiene lease DHCP tramite Relay';
$string['starter_pc1_opens_blog_skola_rs'] = 'PC1 apre blog.skola.rs';
$string['starter_pc1_opens_the_school_site'] = 'PC1 apre il sito della scuola';
$string['starter_pc1_opens_the_web_page_over_tcp'] = 'PC1 apre la pagina web su TCP';
$string['starter_pc1_opens_the_web_server_of_the_vm'] = 'PC1 apre il server web della VM';
$string['starter_pc1_opens_the_web_server_through_the_host'] = 'PC1 apre il server web tramite l\'host';
$string['starter_pc1_opens_web2_through_the_host'] = 'PC1 apre web2 tramite l\'host';
$string['starter_pc1_opens_www_skola_rs'] = 'PC1 apre www.skola.rs';
$string['starter_pc1_pings_pc2'] = 'PC1 effettua ping verso PC2';
$string['starter_pc1_pings_pc2_across_etherchannel'] = 'PC1 effettua ping verso PC2 su EtherChannel';
$string['starter_pc1_pings_pc2_in_vlan_10'] = 'PC1 effettua ping verso PC2 nella VLAN 10';
$string['starter_pc1_pings_pc2_via_ripv2'] = 'PC1 effettua ping verso PC2 tramite RIPv2';
$string['starter_pc1_pings_pc3'] = 'PC1 effettua ping verso PC3';
$string['starter_pc1_pings_pc3_over_eigrp_routes'] = 'PC1 effettua ping verso PC3 su rotte EIGRP';
$string['starter_pc1_reaches_coresrv_through_the_vrrp_gateway'] = 'PC1 raggiunge CoreSrv tramite il gateway VRRP';
$string['starter_pc1_reaches_coresrv_via_vip'] = 'PC1 raggiunge CoreSrv tramite VIP';
$string['starter_pc1_reaches_isp'] = 'PC1 raggiunge l\'ISP';
$string['starter_pc1_reaches_opsserver'] = 'PC1 raggiunge OpsServer';
$string['starter_pc1_reaches_r2_through_both_switches'] = 'PC1 raggiunge R2 tramite entrambi gli switch';
$string['starter_pc1_reaches_the_isp_through_pat'] = 'PC1 raggiunge l\'ISP tramite PAT';
$string['starter_pc1_reaches_the_mail_server'] = 'PC1 raggiunge il server di posta';
$string['starter_pc1_reaches_the_provider'] = 'PC1 raggiunge il provider';
$string['starter_pc1_reaches_the_server_behind_the_router'] = 'PC1 raggiunge il server dietro il router';
$string['starter_pc1_resolves_mail_skola_rs'] = 'PC1 risolve mail.skola.rs';
$string['starter_pc1_resolves_the_name_over_udp'] = 'PC1 risolve il nome su UDP';
$string['starter_pc1_resolves_www_skola_rs_through_the_resolver'] = 'PC1 risolve www.skola.rs tramite il resolver';
$string['starter_pc1_sees_the_bridged_vm'] = 'PC1 vede la VM in modalità bridge';
$string['starter_pc1_still_reaches_the_gateway'] = 'PC1 raggiunge ancora il gateway';
$string['starter_pc2_gets_an_address'] = 'PC2 ottiene un indirizzo';
$string['starter_pc_a1_has_a_private_class_a_address'] = 'PC-A1 ha un indirizzo privato di classe A';
$string['starter_pc_a_pings_pc_b'] = 'PC-A effettua ping verso PC-B';
$string['starter_pc_as1_reaches_cloudsrv'] = 'PC-AS1 raggiunge CloudSrv';
$string['starter_pc_b1_has_a_private_class_b_address'] = 'PC-B1 ha un indirizzo privato di classe B';
$string['starter_pc_c1_has_a_private_class_c_address'] = 'PC-C1 ha un indirizzo privato di classe C';
$string['starter_port_8080_of_the_host_leads_to_port'] = 'La porta 8080 dell\'host porta alla porta 80 di WEB';
$string['starter_r1_establishes_ebgp_peer_with_isp'] = 'R1 stabilisce il peering eBGP con l\'ISP';
$string['starter_r1_forms_2_full_ospf_neighbors'] = 'R1 forma 2 vicini OSPF FULL';
$string['starter_r1_g0_0_is_up_with_192_168'] = 'R1 g0/0 è attiva con 192.168.10.1';
$string['starter_r1_g0_1_is_up_with_192_168'] = 'R1 g0/1 è attiva con 192.168.20.1';
$string['starter_r1_is_hsrp_active'] = 'R1 è HSRP Active';
$string['starter_r1_records_pat_translation'] = 'R1 registra la traduzione PAT';
$string['starter_r1_translates_the_addresses_of_the_cafe'] = 'R1 traduce gli indirizzi dell\'internet café';
$string['starter_route_passes_via_r2'] = 'La rotta passa attraverso R2';
$string['starter_same_vlan_10_connectivity'] = 'Connettività nella stessa VLAN (10)';
$string['starter_sniffer1_captures_traffic'] = 'Sniffer1 cattura il traffico';
$string['starter_snooping_trusts_only_the_port_of_the_real'] = 'Snooping si fida solo della porta del vero server';
$string['starter_students_reach_the_internet_through_pat'] = 'Gli studenti raggiungono Internet tramite PAT';
$string['starter_svi_inter_vlan_ping'] = 'Ping Inter-VLAN tramite SVI';
$string['starter_sw1_is_stp_root_bridge'] = 'SW1 è Root Bridge STP';
$string['starter_teachers_reach_the_school_server'] = 'I docenti raggiungono il server della scuola';
$string['starter_the_a_record_of_www_skola_rs_is'] = 'Il record A di www.skola.rs è corretto';
$string['starter_the_access_point_uses_wpa2'] = 'L\'access point utilizza WPA2';
$string['starter_the_admin_pc_reaches_the_server'] = 'Il PC amministratore raggiunge il server';
$string['starter_the_cable_is_a_crossover_cable'] = 'Il cavo è un cavo incrociato';
$string['starter_the_class_a_pair_talks'] = 'La coppia di classe A comunica';
$string['starter_the_class_b_pair_talks'] = 'La coppia di classe B comunica';
$string['starter_the_class_c_pair_talks'] = 'La coppia di classe C comunica';
$string['starter_the_client_vm_gets_an_address'] = 'La VM client ottiene un indirizzo';
$string['starter_the_client_vm_is_on_the_internal_network'] = 'La VM client è sulla rete interna lab';
$string['starter_the_ids_of_sw1_is_on'] = 'L\'IDS di SW1 è attivo';
$string['starter_the_internal_vms_see_each_other'] = 'Le VM interne si vedono tra loro';
$string['starter_the_laptop_still_reaches_the_server'] = 'Il portatile raggiunge ancora il server';
$string['starter_the_name_server_of_skola_rs_keeps_the'] = 'Il name server di skola.rs mantiene il record MX';
$string['starter_the_outside_does_not_reach_the_inside_network'] = 'L\'esterno non raggiunge la rete interna';
$string['starter_the_outside_opens_the_web_server_in_the'] = 'L\'esterno apre il server web nella DMZ';
$string['starter_the_port_to_the_web_server_is_in'] = 'La porta verso il server web è nella DMZ';
$string['starter_the_proxy_balances_between_app1_and_app2'] = 'Il proxy bilancia tra APP1 e APP2';
$string['starter_the_proxy_blocks_igre_rs'] = 'Il proxy blocca igre.rs';
$string['starter_the_service_answers_100_requests_10_at_a'] = 'Il servizio risponde a 100 richieste, 10 alla volta';
$string['starter_the_student_pc_gets_a_vlan_10_lease'] = 'Il PC studente ottiene un lease VLAN 10';
$string['starter_the_student_pc_is_blocked_by_the_standard'] = 'Il PC studente è bloccato dall\'ACL standard';
$string['starter_the_teacher_pc_gets_a_vlan_20_lease'] = 'Il PC docente ottiene un lease VLAN 20';
$string['starter_the_user_ana_can_list_the_files'] = 'L\'utente ana può elencare i file';
$string['starter_the_vm_web_is_bridged'] = 'La VM WEB è in modalità bridge';
$string['starter_the_wi_fi_network_is_protected_with_wpa2'] = 'La rete Wi-Fi è protetta con WPA2';
$string['starter_the_wired_pc2_reaches_the_server_through_ap3'] = 'Il PC2 cablato raggiunge il server tramite AP3';
$string['starter_two_26_subnets_of_192_168_50_0'] = 'Due sottoreti /26 di 192.168.50.0/24';
$string['starter_virtual_host_blog_skola_rs_with_its_documentroot'] = 'Host virtuale blog.skola.rs con la propria DocumentRoot';
$string['starter_vlan_10_isolated_from_vlan_20'] = 'VLAN 10 isolata dalla VLAN 20';
$string['starter_vlsm_plan_inside_for_and_hosts'] = 'Piano VLSM dentro {net:base} per {num:a}, {num:b} e {num:c} host';
$string['starter_web1_is_published_on_port_8081'] = 'web1 è pubblicato sulla porta 8081';
$string['starter_web2_is_published_on_port_8082'] = 'web2 è pubblicato sulla porta 8082';
$string['usecodelabkey'] = 'Usa la chiave di connessione di CodeLab';
$string['usecodelabkey_desc'] = 'Quando l\'URL o il segreto del runner sopra è vuoto, usa il runner ospitato la cui chiave di connessione è impostata nel plugin CodeLab per TinyMCE (tiny_codelab). Le reti inviate dagli studenti vengono quindi trasmesse a quel servizio e i controlli contano nei suoi limiti.';
$string['wiz_cables'] = 'Cavi';
$string['wiz_devices'] = 'Dispositivi';
$string['wiz_help1'] = 'Costruisci la rete da cui partono gli studenti. Ogni modifica viene salvata nel campo Topologia iniziale qui sotto.';
$string['wiz_help2'] = 'Spunta ciò che gli studenti non devono spostare, eliminare o ricablare. Puoi anche fare clic destro su un dispositivo o cavo sulla tela.';
$string['wiz_help3'] = 'Il peso di un test determina la sua quota del voto: il voto è il peso dei test superati diviso per il peso totale. I test si aggiungono nel costruttore qui sotto.';
$string['wiz_load_preset'] = 'Ricomincia dal modello selezionato';
$string['wiz_no_tests'] = 'Nessun test di valutazione ancora.';
$string['wiz_none'] = 'Nessuno.';
$string['wiz_share'] = 'Quota del voto';
$string['wiz_step1'] = 'Topologia iniziale';
$string['wiz_step2'] = 'Parti bloccate';
$string['wiz_step3'] = 'Punti';
$string['wiz_title'] = 'Procedura guidata attività';
$string['wiz_total'] = 'Peso totale';
