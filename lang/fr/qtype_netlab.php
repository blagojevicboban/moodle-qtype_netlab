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
 * Strings for component 'qtype_netlab', language 'fr'.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['allowtopologyedit'] = 'Autoriser les étudiants à ajouter/supprimer des équipements et des câbles';
$string['builder_addtest'] = '+ Ajouter un test de notation';
$string['builder_labelplaceholder'] = 'Description du test';
$string['builder_remove'] = 'Supprimer';
$string['builder_runtests'] = 'Tester la notation';
$string['builder_togglejson'] = 'Afficher/masquer le JSON brut';
$string['builder_weight'] = 'Coefficient';
$string['cachedef_grades'] = 'Notes NetLab vérifiées par le runner serveur';
$string['error_invalidtests'] = 'Les assertions de notation doivent être un tableau JSON valide.';
$string['error_invalidtopology'] = 'La topologie initiale personnalisée doit être un JSON netlab/v1 valide avec un tableau devices.';
$string['gradingtests'] = 'Assertions de notation (JSON)';
$string['initialtopology'] = 'Topologie initiale personnalisée (netlab/v1 JSON, facultatif)';
$string['noresponse'] = 'Aucune configuration réseau soumise';
$string['personalvalues'] = 'Valeurs personnelles par étudiant : {net:base/22} donne un réseau aléatoire, {num:hosts:50-200} un nombre aléatoire ; réutilisez-les avec {net:base}, {num:hosts}, {mask:base} et {host:base+1}. Elles fonctionnent dans le texte de la question, la topologie initiale et les assertions de notation.';
$string['pleaseconfigurenetwork'] = 'Veuillez interagir avec le simulateur réseau avant d\'envoyer.';
$string['pluginname'] = 'Simulation réseau NetLab';
$string['pluginname_help'] = 'Les étudiants construisent, configurent ou dépannent un réseau informatique interactif (interface graphique + CLI d\'OS réseau) et sont notés automatiquement sur la connectivité, le découpage VLSM et l\'état des protocoles.';
$string['pluginnameadding'] = 'Ajout d\'une question de simulation réseau NetLab';
$string['pluginnameediting'] = 'Modification d\'une question de simulation réseau NetLab';
$string['pluginnamesummary'] = 'Question interactive de simulation réseau avec notation automatique.';
$string['preset'] = 'Préréglage de topologie de base';
$string['preset_acl_http'] = 'ACL étendue (bloquer HTTP, autoriser Ping)';
$string['preset_ap_modes'] = 'Modes de point d\'accès : AP, Répéteur, Client';
$string['preset_arp_mitm'] = 'Usurpation ARP et inspection ARP';
$string['preset_basic_lan'] = 'LAN de base (Switch + 3 PC)';
$string['preset_cable_choice'] = 'Choix du câble : longueur et interférences';
$string['preset_cable_crossover'] = 'Fabrication de câble : croisé (Crossover)';
$string['preset_cable_straight'] = 'Fabrication de câble : droit (Straight-Through)';
$string['preset_cable_troubleshoot'] = 'Testeur de câble : trouver le câble défectueux';
$string['preset_capstone_cafe'] = 'Projet : un cybercafé';
$string['preset_cdp_lldp'] = 'Découverte des voisins CDP et LLDP';
$string['preset_connect_two_lans'] = 'Relier deux LAN avec un routeur';
$string['preset_dhcp_dora'] = 'DHCP : messages DORA et réservation';
$string['preset_dhcp_snooping'] = 'Serveur DHCP pirate et DHCP Snooping';
$string['preset_dhcp_web'] = 'Relais DHCP + DNS + HTTP + ACL';
$string['preset_dns_hierarchy'] = 'Hiérarchie DNS : racine, .rs, skola.rs';
$string['preset_dns_mail_mx'] = 'Enregistrement DNS MX et messagerie';
$string['preset_ebgp'] = 'eBGP entre deux systèmes autonomes';
$string['preset_eigrp'] = 'Routage dynamique EIGRP (AS 100)';
$string['preset_email_imap'] = 'Services utilisateurs : IMAP aux côtés de POP3';
$string['preset_etherchannel'] = 'Agrégation de liens EtherChannel (LACP)';
$string['preset_file_service_ftp'] = 'Service de fichiers : FTP (actif et passif)';
$string['preset_firewall_dmz'] = 'Pare-feu et DMZ : publier uniquement le serveur web';
$string['preset_gre'] = 'Tunnel GRE (site à site via FAI)';
$string['preset_hsrp'] = 'Redondance de passerelle HSRP (Actif/Secours)';
$string['preset_http_load_test'] = 'Test de charge d\'un service web';
$string['preset_http_vhosts'] = 'Serveur web : hôtes virtuels et journal d\'accès';
$string['preset_intervlan'] = 'Routage Inter-VLAN traditionnel (un câble par VLAN)';
$string['preset_ipv4_classes'] = 'Classes d\'adresses IPv4 A, B et C';
$string['preset_ipv6'] = 'IPv6 double pile + NDP + EUI-64';
$string['preset_l3_svi'] = 'Routage Inter-VLAN sur commutateur L3 (SVI)';
$string['preset_nat_pat'] = 'NAT / PAT Overload vers le FAI';
$string['preset_ops_sniffer'] = 'Analyseur de paquets + Syslog + TFTP + Messagerie';
$string['preset_ospf'] = 'OSPFv2 (3 routeurs)';
$string['preset_ospfv3'] = 'Routage IPv6 : OSPFv3 et SLAAC';
$string['preset_port_scan_ids'] = 'Scan de ports et IDS';
$string['preset_portsec_ssh'] = 'Sécurité de ports + administration SSH';
$string['preset_proxy_filter'] = 'Un serveur proxy qui filtre les domaines';
$string['preset_public_private_nat'] = 'Adresses publiques et privées : pourquoi le NAT';
$string['preset_reverse_proxy'] = 'Proxy inverse et répartition de charge';
$string['preset_ripv2'] = 'Routage dynamique RIPv2 (nombre de sauts)';
$string['preset_roas'] = 'VLAN + Router-on-a-Stick';
$string['preset_school'] = 'Projet : petite école (VLAN + DHCP + NAT + ACL)';
$string['preset_static_nat'] = 'NAT statique (serveur web derrière le routeur)';
$string['preset_static_routing'] = 'Routage statique (2 routeurs, 3 réseaux)';
$string['preset_std_acl'] = 'ACL standard (seul l\'administrateur accède au serveur)';
$string['preset_stp'] = 'STP (802.1D) prévention des boucles';
$string['preset_subnet_fixed'] = 'Découpage en sous-réseaux : masque de longueur fixe';
$string['preset_subnet_vlsm_personal'] = 'Découpage en sous-réseaux : plan VLSM avec valeurs personnelles';
$string['preset_tcp_handshake'] = 'TCP : poignée de main en trois temps';
$string['preset_topology_bus'] = 'Topologie : bus';
$string['preset_topology_extended_star'] = 'Topologie : étoile étendue';
$string['preset_topology_mesh'] = 'Topologie : maillage complet';
$string['preset_topology_ring'] = 'Topologie : anneau';
$string['preset_topology_star'] = 'Topologie : étoile';
$string['preset_troubleshooting'] = 'Dépannage 1 (Routeur et passerelle)';
$string['preset_troubleshooting_dhcp'] = 'Dépannage DHCP : relais, plage et passerelle';
$string['preset_troubleshooting_dns'] = 'Dépannage DNS : enregistrement erroné';
$string['preset_troubleshooting_vlan'] = 'Dépannage 2 (VLAN et Trunk)';
$string['preset_udp_dns'] = 'UDP : requête DNS sans poignée de main';
$string['preset_vlan_trunk'] = 'VLAN + Trunk 802.1Q (2 commutateurs)';
$string['preset_vlsm'] = 'Découpage VLSM (/26, /27, /30)';
$string['preset_vm_bridged_service'] = 'Dépannage VM : un serveur web invisible depuis le LAN';
$string['preset_vm_internal_lab'] = 'Relier des VMs : réseau interne avec DHCP';
$string['preset_vm_nat_forward'] = 'Une VM derrière NAT : redirection de ports';
$string['preset_vm_network_modes'] = 'Machines virtuelles : modes réseau';
$string['preset_vm_vs_container'] = 'VMs et conteneurs : noyau partagé et mappage de ports';
$string['preset_vrrp'] = 'Redondance de passerelle VRRP (Maître/Secours)';
$string['preset_wifi'] = 'Wi-Fi (WPA2-PSK) + DHCP + serveur web';
$string['preset_wifi_hardening'] = 'Durcissement d\'un réseau Wi-Fi : WEP, SSID caché, filtre MAC';
$string['privacy:metadata'] = 'Le type de question NetLab ne stocke aucune donnée personnelle en dehors des tentatives de questions standard de Moodle.';
$string['privacy:metadata:runner'] = 'Lorsqu\'un CodeLab Runner est configuré pour la vérification d\'examen ou que la clé de connexion CodeLab est utilisée, le JSON de la topologie soumise y est envoyé pour une notation déterministe.';
$string['privacy:metadata:runner:site'] = 'Un court identifiant du site Moodle, dérivé de son adresse ou indiqué dans la clé de connexion.';
$string['privacy:metadata:runner:topology'] = 'Le JSON de la topologie NetLab soumise.';
$string['runnersecret'] = 'Secret partagé du runner';
$string['runnersecret_desc'] = 'Secret HMAC-SHA256 partagé avec le service CodeLab Runner.';
$string['runnertimeout'] = 'Délai d\'attente du runner (secondes)';
$string['runnertimeout_desc'] = 'Temps maximal d\'attente en secondes pour le runner NetLab côté serveur.';
$string['runnerurl'] = 'URL du CodeLab Runner (facultatif)';
$string['runnerurl_desc'] = 'Adresse d\'un CodeLab Runner 0.45.0 ou plus récent (POST /netlab/grade). Il simule le réseau soumis sur le serveur afin que le ping, le routage et les autres vérifications dynamiques ne dépendent pas du navigateur de l\'étudiant. Si le runner ne répond pas, les résultats du navigateur sont utilisés. Laissez vide pour n\'utiliser que ceux-ci, sauf si la clé de connexion CodeLab est utilisée (ci-dessous).';
$string['starter_192_168_1_200_is_reserved_for_pc2'] = '192.168.1.200 est réservée pour PC2';
$string['starter_a_scan_of_the_server_is_detected'] = 'Un scan du serveur est détecté';
$string['starter_a_shielded_or_optical_cable_next_to_the'] = 'Un câble blindé ou optique à côté des moteurs';
$string['starter_adminpc_authenticates_via_ssh'] = 'AdminPC s\'authentifie via SSH';
$string['starter_arp_inspection_is_on'] = 'L\'inspection ARP est activée';
$string['starter_arp_spoofing_of_pc1_fails'] = 'L\'usurpation ARP de PC1 échoue';
$string['starter_assign_sw2_fa0_1_to_vlan_10'] = 'Affecter SW2 fa0/1 au VLAN 10';
$string['starter_dns_resolves_www_tsp_edu_rs'] = 'DNS résout www.tsp.edu.rs';
$string['starter_domaci_txt_is_uploaded_to_the_ftp_server'] = 'domaci.txt est téléversé sur le serveur FTP';
$string['starter_enable_r1_g0_1'] = 'Activer R1 g0/1';
$string['starter_enable_trunk_sw2_g0_1'] = 'Activer le trunk sur SW2 g0/1';
$string['starter_ext_opens_the_web_server_through_static_nat'] = 'EXT ouvre le serveur web via NAT statique';
$string['starter_hq_pc_pings_branch_pc_through_gre_tunnel0'] = 'HQ-PC pingue Branch-PC à travers le tunnel GRE Tunnel0';
$string['starter_http_200_ok_from_webserver'] = 'HTTP 200 OK depuis WebServer';
$string['starter_http_blocked_by_extended_acl'] = 'HTTP bloqué par l\'ACL étendue';
$string['starter_icmp_ping_permitted'] = 'Ping ICMP autorisé';
$string['starter_inter_vlan_ping_pc1_pc2'] = 'Ping Inter-VLAN PC1 -> PC2';
$string['starter_ipv6_ping_pc1_pc2'] = 'Ping IPv6 PC1 -> PC2';
$string['starter_ipv6_ping_pc1_pc2_over_ospfv3'] = 'Ping IPv6 PC1 -> PC2 via OSPFv3';
$string['starter_lap_gets_an_address_over_wi_fi'] = 'LAP obtient une adresse en Wi-Fi';
$string['starter_lap_uses_the_repeater_ap2'] = 'LAP utilise le répéteur AP2';
$string['starter_laptop1_associated_with_wifi_ap'] = 'Laptop1 associé à WiFi-AP';
$string['starter_laptop1_gets_dhcp_lease_over_wi_fi'] = 'Laptop1 obtient un bail DHCP en Wi-Fi';
$string['starter_laptop1_reaches_web_portal'] = 'Laptop1 atteint le portail web';
$string['starter_loop_free_l2_connectivity'] = 'Connectivité L2 sans boucle';
$string['starter_mx_record_of_skola_rs_points_to_mail'] = 'L\'enregistrement MX de skola.rs pointe vers mail.skola.rs';
$string['starter_non_overlapping_vlsm_allocation_inside_192_168_10'] = 'Allocation VLSM sans chevauchement dans 192.168.10.0/24';
$string['starter_optical_fiber_between_the_buildings'] = 'Fibre optique entre les bâtiments';
$string['starter_ospf_prefers_gigabit_path_via_r2'] = 'OSPF préfère le chemin Gigabit via R2';
$string['starter_pat_is_configured_on_r1'] = 'PAT est configuré sur R1';
$string['starter_pc1_cable_is_straight_through_t568b'] = 'Le câble de PC1 est droit T568B';
$string['starter_pc1_does_not_see_the_vm_behind_nat'] = 'PC1 ne voit pas la VM derrière NAT';
$string['starter_pc1_gets_a_page_through_the_proxy'] = 'PC1 charge une page via le proxy';
$string['starter_pc1_gets_an_address'] = 'PC1 obtient une adresse';
$string['starter_pc1_gets_dhcp_lease_via_relay'] = 'PC1 obtient un bail DHCP via le relais';
$string['starter_pc1_opens_blog_skola_rs'] = 'PC1 ouvre blog.skola.rs';
$string['starter_pc1_opens_the_school_site'] = 'PC1 ouvre le site de l\'école';
$string['starter_pc1_opens_the_web_page_over_tcp'] = 'PC1 ouvre la page web sur TCP';
$string['starter_pc1_opens_the_web_server_of_the_vm'] = 'PC1 ouvre le serveur web de la VM';
$string['starter_pc1_opens_the_web_server_through_the_host'] = 'PC1 ouvre le serveur web via l\'hôte';
$string['starter_pc1_opens_web2_through_the_host'] = 'PC1 ouvre web2 via l\'hôte';
$string['starter_pc1_opens_www_skola_rs'] = 'PC1 ouvre www.skola.rs';
$string['starter_pc1_pings_pc2'] = 'PC1 pingue PC2';
$string['starter_pc1_pings_pc2_across_etherchannel'] = 'PC1 pingue PC2 à travers EtherChannel';
$string['starter_pc1_pings_pc2_in_vlan_10'] = 'PC1 pingue PC2 dans le VLAN 10';
$string['starter_pc1_pings_pc2_via_ripv2'] = 'PC1 pingue PC2 via RIPv2';
$string['starter_pc1_pings_pc3'] = 'PC1 pingue PC3';
$string['starter_pc1_pings_pc3_over_eigrp_routes'] = 'PC1 pingue PC3 via les routes EIGRP';
$string['starter_pc1_reaches_coresrv_through_the_vrrp_gateway'] = 'PC1 atteint CoreSrv via la passerelle VRRP';
$string['starter_pc1_reaches_coresrv_via_vip'] = 'PC1 atteint CoreSrv via VIP';
$string['starter_pc1_reaches_isp'] = 'PC1 atteint le FAI';
$string['starter_pc1_reaches_opsserver'] = 'PC1 atteint OpsServer';
$string['starter_pc1_reaches_r2_through_both_switches'] = 'PC1 atteint R2 à travers les deux commutateurs';
$string['starter_pc1_reaches_the_isp_through_pat'] = 'PC1 atteint le FAI via PAT';
$string['starter_pc1_reaches_the_mail_server'] = 'PC1 atteint le serveur de messagerie';
$string['starter_pc1_reaches_the_provider'] = 'PC1 atteint le fournisseur';
$string['starter_pc1_reaches_the_server_behind_the_router'] = 'PC1 atteint le serveur derrière le routeur';
$string['starter_pc1_resolves_mail_skola_rs'] = 'PC1 résout mail.skola.rs';
$string['starter_pc1_resolves_the_name_over_udp'] = 'PC1 résout le nom sur UDP';
$string['starter_pc1_resolves_www_skola_rs_through_the_resolver'] = 'PC1 résout www.skola.rs via le résolveur';
$string['starter_pc1_sees_the_bridged_vm'] = 'PC1 voit la VM en mode pont';
$string['starter_pc1_still_reaches_the_gateway'] = 'PC1 atteint toujours la passerelle';
$string['starter_pc2_gets_an_address'] = 'PC2 obtient une adresse';
$string['starter_pc_a1_has_a_private_class_a_address'] = 'PC-A1 possède une adresse privée de classe A';
$string['starter_pc_a_pings_pc_b'] = 'PC-A pingue PC-B';
$string['starter_pc_as1_reaches_cloudsrv'] = 'PC-AS1 atteint CloudSrv';
$string['starter_pc_b1_has_a_private_class_b_address'] = 'PC-B1 possède une adresse privée de classe B';
$string['starter_pc_c1_has_a_private_class_c_address'] = 'PC-C1 possède une adresse privée de classe C';
$string['starter_port_8080_of_the_host_leads_to_port'] = 'Le port 8080 de l\'hôte mène au port 80 de WEB';
$string['starter_r1_establishes_ebgp_peer_with_isp'] = 'R1 établit un voisinage eBGP avec le FAI';
$string['starter_r1_forms_2_full_ospf_neighbors'] = 'R1 forme 2 voisins OSPF en état FULL';
$string['starter_r1_g0_0_is_up_with_192_168'] = 'R1 g0/0 est active avec 192.168.10.1';
$string['starter_r1_g0_1_is_up_with_192_168'] = 'R1 g0/1 est active avec 192.168.20.1';
$string['starter_r1_is_hsrp_active'] = 'R1 est HSRP Active';
$string['starter_r1_records_pat_translation'] = 'R1 enregistre la traduction PAT';
$string['starter_r1_translates_the_addresses_of_the_cafe'] = 'R1 traduit les adresses du cybercafé';
$string['starter_route_passes_via_r2'] = 'La route passe par R2';
$string['starter_same_vlan_10_connectivity'] = 'Connectivité dans le même VLAN (10)';
$string['starter_sniffer1_captures_traffic'] = 'Sniffer1 capture le trafic';
$string['starter_snooping_trusts_only_the_port_of_the_real'] = 'Snooping ne fait confiance qu\'au port du vrai serveur';
$string['starter_students_reach_the_internet_through_pat'] = 'Les étudiants accèdent à Internet via PAT';
$string['starter_svi_inter_vlan_ping'] = 'Ping Inter-VLAN par SVI';
$string['starter_sw1_is_stp_root_bridge'] = 'SW1 est pont racine STP';
$string['starter_teachers_reach_the_school_server'] = 'Les enseignants atteignent le serveur de l\'école';
$string['starter_the_a_record_of_www_skola_rs_is'] = 'L\'enregistrement A de www.skola.rs est corrigé';
$string['starter_the_access_point_uses_wpa2'] = 'Le point d\'accès utilise WPA2';
$string['starter_the_admin_pc_reaches_the_server'] = 'Le PC administrateur atteint le serveur';
$string['starter_the_cable_is_a_crossover_cable'] = 'Le câble est un câble croisé';
$string['starter_the_class_a_pair_talks'] = 'La paire de classe A communique';
$string['starter_the_class_b_pair_talks'] = 'La paire de classe B communique';
$string['starter_the_class_c_pair_talks'] = 'La paire de classe C communique';
$string['starter_the_client_vm_gets_an_address'] = 'La VM cliente obtient une adresse';
$string['starter_the_client_vm_is_on_the_internal_network'] = 'La VM cliente est sur le réseau interne lab';
$string['starter_the_ids_of_sw1_is_on'] = 'L\'IDS de SW1 est activé';
$string['starter_the_internal_vms_see_each_other'] = 'Les VMs internes se voient entre elles';
$string['starter_the_laptop_still_reaches_the_server'] = 'Le portable atteint toujours le serveur';
$string['starter_the_name_server_of_skola_rs_keeps_the'] = 'Le serveur de noms de skola.rs conserve l\'enregistrement MX';
$string['starter_the_outside_does_not_reach_the_inside_network'] = 'L\'extérieur n\'atteint pas le réseau interne';
$string['starter_the_outside_opens_the_web_server_in_the'] = 'L\'extérieur ouvre le serveur web dans la DMZ';
$string['starter_the_port_to_the_web_server_is_in'] = 'Le port vers le serveur web est dans la DMZ';
$string['starter_the_proxy_balances_between_app1_and_app2'] = 'Le proxy répartit la charge entre APP1 et APP2';
$string['starter_the_proxy_blocks_igre_rs'] = 'Le proxy bloque igre.rs';
$string['starter_the_service_answers_100_requests_10_at_a'] = 'Le service répond à 100 requêtes, 10 à la fois';
$string['starter_the_student_pc_gets_a_vlan_10_lease'] = 'Le PC étudiant obtient un bail VLAN 10';
$string['starter_the_student_pc_is_blocked_by_the_standard'] = 'Le PC étudiant est bloqué par l\'ACL standard';
$string['starter_the_teacher_pc_gets_a_vlan_20_lease'] = 'Le PC enseignant obtient un bail VLAN 20';
$string['starter_the_user_ana_can_list_the_files'] = 'L\'utilisatrice ana peut lister les fichiers';
$string['starter_the_vm_web_is_bridged'] = 'La VM WEB est en mode pont';
$string['starter_the_wi_fi_network_is_protected_with_wpa2'] = 'Le réseau Wi-Fi est protégé par WPA2';
$string['starter_the_wired_pc2_reaches_the_server_through_ap3'] = 'Le PC2 filaire atteint le serveur via AP3';
$string['starter_two_26_subnets_of_192_168_50_0'] = 'Deux sous-réseaux /26 de 192.168.50.0/24';
$string['starter_virtual_host_blog_skola_rs_with_its_documentroot'] = 'Hôte virtuel blog.skola.rs avec son DocumentRoot';
$string['starter_vlan_10_isolated_from_vlan_20'] = 'VLAN 10 isolé du VLAN 20';
$string['starter_vlsm_plan_inside_for_and_hosts'] = 'Plan VLSM dans {net:base} pour {num:a}, {num:b} et {num:c} hôtes';
$string['starter_web1_is_published_on_port_8081'] = 'web1 est publié sur le port 8081';
$string['starter_web2_is_published_on_port_8082'] = 'web2 est publié sur le port 8082';
$string['usecodelabkey'] = 'Utiliser la clé de connexion de CodeLab';
$string['usecodelabkey_desc'] = 'Lorsque l\'URL ou le secret du runner ci-dessus est vide, utilise le runner hébergé dont la clé de connexion est configurée dans le plugin CodeLab pour TinyMCE (tiny_codelab). Les réseaux soumis par les étudiants sont alors envoyés à ce service et les vérifications comptent dans ses limites.';
$string['wiz_cables'] = 'Câbles';
$string['wiz_devices'] = 'Équipements';
$string['wiz_help1'] = 'Construisez le réseau dont partent les étudiants. Chaque modification est enregistrée dans le champ Topologie initiale ci-dessous.';
$string['wiz_help2'] = 'Cochez ce que les étudiants ne doivent ni déplacer, ni supprimer, ni recâbler. Vous pouvez aussi faire un clic droit sur un équipement ou un câble sur le canevas.';
$string['wiz_help3'] = 'Le poids d\'un test détermine sa part de la note : la note est le poids des tests réussis divisé par le poids total. Les tests s\'ajoutent dans le constructeur ci-dessous.';
$string['wiz_load_preset'] = 'Recommencer à partir du préréglage sélectionné';
$string['wiz_no_tests'] = 'Aucun test de notation pour le moment.';
$string['wiz_none'] = 'Aucun.';
$string['wiz_share'] = 'Part de la note';
$string['wiz_step1'] = 'Topologie initiale';
$string['wiz_step2'] = 'Éléments verrouillés';
$string['wiz_step3'] = 'Points';
$string['wiz_title'] = 'Assistant d\'activité';
$string['wiz_total'] = 'Poids total';
