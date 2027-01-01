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
 * Strings for component 'qtype_netlab', language 'es'.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['allowtopologyedit'] = 'Permitir a los estudiantes añadir/eliminar dispositivos y cables';
$string['builder_addtest'] = '+ Añadir prueba de calificación';
$string['builder_labelplaceholder'] = 'Descripción de la prueba';
$string['builder_remove'] = 'Eliminar';
$string['builder_runtests'] = 'Probar calificación';
$string['builder_togglejson'] = 'Mostrar/ocultar JSON sin procesar';
$string['builder_weight'] = 'Peso';
$string['cachedef_grades'] = 'Calificaciones de NetLab verificadas en el runner del servidor';
$string['error_invalidtests'] = 'Las aserciones de calificación deben ser un array JSON válido.';
$string['error_invalidtopology'] = 'La topología inicial personalizada debe ser un JSON netlab/v1 válido con un array devices.';
$string['gradingtests'] = 'Aserciones de calificación (JSON)';
$string['initialtopology'] = 'Topología inicial personalizada (netlab/v1 JSON, opcional)';
$string['noresponse'] = 'No se envió ninguna configuración de red';
$string['personalvalues'] = 'Valores personales por estudiante: {net:base/22} genera una red aleatoria, {num:hosts:50-200} un número aleatorio; vuelva a referirse a ellos como {net:base}, {num:hosts}, {mask:base} y {host:base+1}. Funcionan en el texto de la pregunta, la topología inicial y las aserciones de calificación.';
$string['pleaseconfigurenetwork'] = 'Por favor, interactúe con el simulador de red antes de enviar.';
$string['pluginname'] = 'Simulación de redes NetLab';
$string['pluginname_help'] = 'Los estudiantes construyen, configuran o diagnostican una red informática interactiva (GUI + CLI de sistema operativo de red) y se califican automáticamente en conectividad, subnetting VLSM y estado de protocolos.';
$string['pluginnameadding'] = 'Añadir una pregunta de simulación de redes NetLab';
$string['pluginnameediting'] = 'Editar una pregunta de simulación de redes NetLab';
$string['pluginnamesummary'] = 'Pregunta interactiva de simulación de redes informáticas con calificación automática.';
$string['preset'] = 'Plantilla de topología base';
$string['preset_acl_http'] = 'ACL extendida (bloquear HTTP, permitir Ping)';
$string['preset_ap_modes'] = 'Modos de punto de acceso: AP, Repetidor, Cliente';
$string['preset_arp_mitm'] = 'Suplantación ARP e inspección ARP';
$string['preset_basic_lan'] = 'LAN básica (Switch + 3 PC)';
$string['preset_cable_choice'] = 'Elección de cable: longitud e interferencias';
$string['preset_cable_crossover'] = 'Fabricación de cable: cruzado (Crossover)';
$string['preset_cable_straight'] = 'Fabricación de cable: directo (Straight-Through)';
$string['preset_cable_troubleshoot'] = 'Comprobador de cables: encontrar el cable defectuoso';
$string['preset_capstone_cafe'] = 'Proyecto: un cibercafé';
$string['preset_cdp_lldp'] = 'Descubrimiento de vecinos CDP y LLDP';
$string['preset_connect_two_lans'] = 'Conectar dos LAN con un router';
$string['preset_dhcp_dora'] = 'DHCP: mensajes DORA y una reserva';
$string['preset_dhcp_snooping'] = 'Servidor DHCP falso y DHCP Snooping';
$string['preset_dhcp_web'] = 'DHCP Relay + DNS + HTTP + ACL';
$string['preset_dns_hierarchy'] = 'Jerarquía DNS: raíz, .rs, skola.rs';
$string['preset_dns_mail_mx'] = 'Registro DNS MX y correo';
$string['preset_ebgp'] = 'eBGP entre dos sistemas autónomos';
$string['preset_eigrp'] = 'Enrutamiento dinámico EIGRP (AS 100)';
$string['preset_email_imap'] = 'Servicios de usuario: IMAP junto a POP3';
$string['preset_etherchannel'] = 'Agregación de enlaces EtherChannel (LACP)';
$string['preset_file_service_ftp'] = 'Servicio de archivos: FTP (activo y pasivo)';
$string['preset_firewall_dmz'] = 'Cortafuegos y DMZ: publicar solo el servidor web';
$string['preset_gre'] = 'Túnel GRE (sitio a sitio sobre ISP)';
$string['preset_hsrp'] = 'Redundancia de puerta de enlace HSRP (Activo/En espera)';
$string['preset_http_load_test'] = 'Prueba de carga de un servicio web';
$string['preset_http_vhosts'] = 'Servidor web: hosts virtuales y registro de acceso';
$string['preset_intervlan'] = 'Enrutamiento Inter-VLAN tradicional (un cable por VLAN)';
$string['preset_ipv4_classes'] = 'Clases de direcciones IPv4 A, B y C';
$string['preset_ipv6'] = 'IPv6 doble pila + NDP + EUI-64';
$string['preset_l3_svi'] = 'Enrutamiento Inter-VLAN en switch L3 (SVI)';
$string['preset_nat_pat'] = 'NAT / PAT Overload hacia el ISP';
$string['preset_ops_sniffer'] = 'Analizador de paquetes + Syslog + TFTP + Correo';
$string['preset_ospf'] = 'OSPFv2 (3 routers)';
$string['preset_ospfv3'] = 'Enrutamiento IPv6: OSPFv3 y SLAAC';
$string['preset_port_scan_ids'] = 'Escaneo de puertos y un IDS';
$string['preset_portsec_ssh'] = 'Seguridad de puertos + gestión SSH';
$string['preset_proxy_filter'] = 'Un servidor proxy que filtra dominios';
$string['preset_public_private_nat'] = 'Direcciones públicas y privadas: por qué NAT';
$string['preset_reverse_proxy'] = 'Proxy inverso y balanceo de carga';
$string['preset_ripv2'] = 'Enrutamiento dinámico RIPv2 (conteo de saltos)';
$string['preset_roas'] = 'VLAN + Router-on-a-Stick';
$string['preset_school'] = 'Proyecto: escuela pequeña (VLAN + DHCP + NAT + ACL)';
$string['preset_static_nat'] = 'NAT estático (servidor web detrás del router)';
$string['preset_static_routing'] = 'Enrutamiento estático (2 routers, 3 redes)';
$string['preset_std_acl'] = 'ACL estándar (solo el administrador llega al servidor)';
$string['preset_stp'] = 'STP (802.1D) prevención de bucles';
$string['preset_subnet_fixed'] = 'Subnetting: máscara de longitud fija';
$string['preset_subnet_vlsm_personal'] = 'Subnetting: plan VLSM con valores personales';
$string['preset_tcp_handshake'] = 'TCP: saludo de tres vías';
$string['preset_topology_bus'] = 'Topología: bus';
$string['preset_topology_extended_star'] = 'Topología: estrella extendida';
$string['preset_topology_mesh'] = 'Topología: malla completa';
$string['preset_topology_ring'] = 'Topología: anillo';
$string['preset_topology_star'] = 'Topología: estrella';
$string['preset_troubleshooting'] = 'Resolución de problemas 1 (Router y puerta de enlace)';
$string['preset_troubleshooting_dhcp'] = 'Resolución DHCP: Relay, grupo y puerta de enlace';
$string['preset_troubleshooting_dns'] = 'Resolución DNS: un registro erróneo';
$string['preset_troubleshooting_vlan'] = 'Resolución de problemas 2 (VLAN y Trunk)';
$string['preset_udp_dns'] = 'UDP: consulta DNS sin saludo previo';
$string['preset_vlan_trunk'] = 'VLAN + Trunk 802.1Q (2 switches)';
$string['preset_vlsm'] = 'Subnetting VLSM (/26, /27, /30)';
$string['preset_vm_bridged_service'] = 'Diagnóstico VM: un servidor web que la LAN no ve';
$string['preset_vm_internal_lab'] = 'Conectar VMs: una red interna con DHCP';
$string['preset_vm_nat_forward'] = 'Una VM detrás de NAT: reenvío de puertos';
$string['preset_vm_network_modes'] = 'Máquinas virtuales: modos de red';
$string['preset_vm_vs_container'] = 'VMs y contenedores: núcleo compartido y mapeo de puertos';
$string['preset_vrrp'] = 'Redundancia de puerta de enlace VRRP (Maestro/Respaldo)';
$string['preset_wifi'] = 'Wi-Fi (WPA2-PSK) + DHCP + servidor web';
$string['preset_wifi_hardening'] = 'Endurecimiento de red inalámbrica: WEP, SSID oculto, filtro MAC';
$string['privacy:metadata'] = 'El tipo de pregunta NetLab no almacena ningún dato personal fuera de los intentos de preguntas estándar de Moodle.';
$string['privacy:metadata:runner'] = 'Cuando se configura un CodeLab Runner para verificación de examen o se usa la clave de conexión de CodeLab, el JSON de la topología enviada se remite para su calificación determinista.';
$string['privacy:metadata:runner:site'] = 'Un identificador corto del sitio Moodle, creado a partir de su dirección o indicado en la clave de conexión.';
$string['privacy:metadata:runner:topology'] = 'El JSON de la topología NetLab enviada.';
$string['runnersecret'] = 'Secreto compartido del runner';
$string['runnersecret_desc'] = 'Secreto HMAC-SHA256 compartido con el servicio CodeLab Runner.';
$string['runnertimeout'] = 'Tiempo límite del runner (segundos)';
$string['runnertimeout_desc'] = 'Tiempo máximo en segundos de espera para el runner NetLab del servidor.';
$string['runnerurl'] = 'URL de CodeLab Runner (opcional)';
$string['runnerurl_desc'] = 'Dirección de un CodeLab Runner 0.45.0 o posterior (POST /netlab/grade). Simula la red enviada en el servidor, de modo que ping, enrutamiento y otras comprobaciones dinámicas no dependen del navegador del estudiante. Si el runner no responde, se usan los resultados del navegador. Déjelo vacío para usar solo esos resultados, salvo que se use la clave de conexión de CodeLab (abajo).';
$string['starter_192_168_1_200_is_reserved_for_pc2'] = '192.168.1.200 está reservada para PC2';
$string['starter_a_scan_of_the_server_is_detected'] = 'Se detecta un escaneo del servidor';
$string['starter_a_shielded_or_optical_cable_next_to_the'] = 'Un cable apantallado u óptico junto a los motores';
$string['starter_adminpc_authenticates_via_ssh'] = 'AdminPC se autentica por SSH';
$string['starter_arp_inspection_is_on'] = 'La inspección ARP está activada';
$string['starter_arp_spoofing_of_pc1_fails'] = 'La suplantación ARP contra PC1 falla';
$string['starter_assign_sw2_fa0_1_to_vlan_10'] = 'Asignar SW2 fa0/1 a la VLAN 10';
$string['starter_dns_resolves_www_tsp_edu_rs'] = 'DNS resuelve www.tsp.edu.rs';
$string['starter_domaci_txt_is_uploaded_to_the_ftp_server'] = 'domaci.txt está subido al servidor FTP';
$string['starter_enable_r1_g0_1'] = 'Habilitar R1 g0/1';
$string['starter_enable_trunk_sw2_g0_1'] = 'Habilitar trunk en SW2 g0/1';
$string['starter_ext_opens_the_web_server_through_static_nat'] = 'EXT abre el servidor web mediante NAT estático';
$string['starter_hq_pc_pings_branch_pc_through_gre_tunnel0'] = 'HQ-PC hace ping a Branch-PC por el túnel GRE Tunnel0';
$string['starter_http_200_ok_from_webserver'] = 'HTTP 200 OK desde WebServer';
$string['starter_http_blocked_by_extended_acl'] = 'HTTP bloqueado por ACL extendida';
$string['starter_icmp_ping_permitted'] = 'Ping ICMP permitido';
$string['starter_inter_vlan_ping_pc1_pc2'] = 'Ping Inter-VLAN PC1 -> PC2';
$string['starter_ipv6_ping_pc1_pc2'] = 'Ping IPv6 PC1 -> PC2';
$string['starter_ipv6_ping_pc1_pc2_over_ospfv3'] = 'Ping IPv6 PC1 -> PC2 sobre OSPFv3';
$string['starter_lap_gets_an_address_over_wi_fi'] = 'LAP obtiene una dirección por Wi-Fi';
$string['starter_lap_uses_the_repeater_ap2'] = 'LAP usa el repetidor AP2';
$string['starter_laptop1_associated_with_wifi_ap'] = 'Laptop1 asociado a WiFi-AP';
$string['starter_laptop1_gets_dhcp_lease_over_wi_fi'] = 'Laptop1 obtiene concesión DHCP por Wi-Fi';
$string['starter_laptop1_reaches_web_portal'] = 'Laptop1 llega al portal web';
$string['starter_loop_free_l2_connectivity'] = 'Conectividad L2 sin bucles';
$string['starter_mx_record_of_skola_rs_points_to_mail'] = 'El registro MX de skola.rs apunta a mail.skola.rs';
$string['starter_non_overlapping_vlsm_allocation_inside_192_168_10'] = 'Asignación VLSM sin solapamientos dentro de 192.168.10.0/24';
$string['starter_optical_fiber_between_the_buildings'] = 'Fibra óptica entre los edificios';
$string['starter_ospf_prefers_gigabit_path_via_r2'] = 'OSPF prefiere la ruta Gigabit vía R2';
$string['starter_pat_is_configured_on_r1'] = 'PAT está configurado en R1';
$string['starter_pc1_cable_is_straight_through_t568b'] = 'El cable de PC1 es directo T568B';
$string['starter_pc1_does_not_see_the_vm_behind_nat'] = 'PC1 no ve la VM detrás de NAT';
$string['starter_pc1_gets_a_page_through_the_proxy'] = 'PC1 obtiene una página a través del proxy';
$string['starter_pc1_gets_an_address'] = 'PC1 obtiene una dirección';
$string['starter_pc1_gets_dhcp_lease_via_relay'] = 'PC1 obtiene concesión DHCP vía Relay';
$string['starter_pc1_opens_blog_skola_rs'] = 'PC1 abre blog.skola.rs';
$string['starter_pc1_opens_the_school_site'] = 'PC1 abre el sitio de la escuela';
$string['starter_pc1_opens_the_web_page_over_tcp'] = 'PC1 abre la página web sobre TCP';
$string['starter_pc1_opens_the_web_server_of_the_vm'] = 'PC1 abre el servidor web de la VM';
$string['starter_pc1_opens_the_web_server_through_the_host'] = 'PC1 abre el servidor web a través del host';
$string['starter_pc1_opens_web2_through_the_host'] = 'PC1 abre web2 a través del host';
$string['starter_pc1_opens_www_skola_rs'] = 'PC1 abre www.skola.rs';
$string['starter_pc1_pings_pc2'] = 'PC1 hace ping a PC2';
$string['starter_pc1_pings_pc2_across_etherchannel'] = 'PC1 hace ping a PC2 a través de EtherChannel';
$string['starter_pc1_pings_pc2_in_vlan_10'] = 'PC1 hace ping a PC2 en la VLAN 10';
$string['starter_pc1_pings_pc2_via_ripv2'] = 'PC1 hace ping a PC2 vía RIPv2';
$string['starter_pc1_pings_pc3'] = 'PC1 hace ping a PC3';
$string['starter_pc1_pings_pc3_over_eigrp_routes'] = 'PC1 hace ping a PC3 por rutas EIGRP';
$string['starter_pc1_reaches_coresrv_through_the_vrrp_gateway'] = 'PC1 llega a CoreSrv por la puerta de enlace VRRP';
$string['starter_pc1_reaches_coresrv_via_vip'] = 'PC1 llega a CoreSrv vía VIP';
$string['starter_pc1_reaches_isp'] = 'PC1 llega al ISP';
$string['starter_pc1_reaches_opsserver'] = 'PC1 llega a OpsServer';
$string['starter_pc1_reaches_r2_through_both_switches'] = 'PC1 llega a R2 a través de ambos switches';
$string['starter_pc1_reaches_the_isp_through_pat'] = 'PC1 llega al ISP mediante PAT';
$string['starter_pc1_reaches_the_mail_server'] = 'PC1 llega al servidor de correo';
$string['starter_pc1_reaches_the_provider'] = 'PC1 llega al proveedor';
$string['starter_pc1_reaches_the_server_behind_the_router'] = 'PC1 llega al servidor detrás del router';
$string['starter_pc1_resolves_mail_skola_rs'] = 'PC1 resuelve mail.skola.rs';
$string['starter_pc1_resolves_the_name_over_udp'] = 'PC1 resuelve el nombre sobre UDP';
$string['starter_pc1_resolves_www_skola_rs_through_the_resolver'] = 'PC1 resuelve www.skola.rs mediante el resolvedor';
$string['starter_pc1_sees_the_bridged_vm'] = 'PC1 ve la VM en modo puente';
$string['starter_pc1_still_reaches_the_gateway'] = 'PC1 sigue llegando a la puerta de enlace';
$string['starter_pc2_gets_an_address'] = 'PC2 obtiene una dirección';
$string['starter_pc_a1_has_a_private_class_a_address'] = 'PC-A1 tiene una dirección privada de clase A';
$string['starter_pc_a_pings_pc_b'] = 'PC-A hace ping a PC-B';
$string['starter_pc_as1_reaches_cloudsrv'] = 'PC-AS1 llega a CloudSrv';
$string['starter_pc_b1_has_a_private_class_b_address'] = 'PC-B1 tiene una dirección privada de clase B';
$string['starter_pc_c1_has_a_private_class_c_address'] = 'PC-C1 tiene una dirección privada de clase C';
$string['starter_port_8080_of_the_host_leads_to_port'] = 'El puerto 8080 del host lleva al puerto 80 de WEB';
$string['starter_r1_establishes_ebgp_peer_with_isp'] = 'R1 establece vecindad eBGP con el ISP';
$string['starter_r1_forms_2_full_ospf_neighbors'] = 'R1 forma 2 vecinos OSPF en estado FULL';
$string['starter_r1_g0_0_is_up_with_192_168'] = 'R1 g0/0 está activa con 192.168.10.1';
$string['starter_r1_g0_1_is_up_with_192_168'] = 'R1 g0/1 está activa con 192.168.20.1';
$string['starter_r1_is_hsrp_active'] = 'R1 es HSRP Active';
$string['starter_r1_records_pat_translation'] = 'R1 registra la traducción PAT';
$string['starter_r1_translates_the_addresses_of_the_cafe'] = 'R1 traduce las direcciones del cibercafé';
$string['starter_route_passes_via_r2'] = 'La ruta pasa por R2';
$string['starter_same_vlan_10_connectivity'] = 'Conectividad en la misma VLAN (10)';
$string['starter_sniffer1_captures_traffic'] = 'Sniffer1 captura tráfico';
$string['starter_snooping_trusts_only_the_port_of_the_real'] = 'Snooping confía solo en el puerto del servidor real';
$string['starter_students_reach_the_internet_through_pat'] = 'Los estudiantes llegan a Internet mediante PAT';
$string['starter_svi_inter_vlan_ping'] = 'Ping Inter-VLAN por SVI';
$string['starter_sw1_is_stp_root_bridge'] = 'SW1 es puente raíz STP';
$string['starter_teachers_reach_the_school_server'] = 'Los profesores llegan al servidor de la escuela';
$string['starter_the_a_record_of_www_skola_rs_is'] = 'El registro A de www.skola.rs está corregido';
$string['starter_the_access_point_uses_wpa2'] = 'El punto de acceso usa WPA2';
$string['starter_the_admin_pc_reaches_the_server'] = 'El PC administrador llega al servidor';
$string['starter_the_cable_is_a_crossover_cable'] = 'El cable es un cable cruzado';
$string['starter_the_class_a_pair_talks'] = 'El par de clase A se comunica';
$string['starter_the_class_b_pair_talks'] = 'El par de clase B se comunica';
$string['starter_the_class_c_pair_talks'] = 'El par de clase C se comunica';
$string['starter_the_client_vm_gets_an_address'] = 'La VM cliente obtiene una dirección';
$string['starter_the_client_vm_is_on_the_internal_network'] = 'La VM cliente está en la red interna lab';
$string['starter_the_ids_of_sw1_is_on'] = 'El IDS de SW1 está activado';
$string['starter_the_internal_vms_see_each_other'] = 'Las VMs internas se ven entre sí';
$string['starter_the_laptop_still_reaches_the_server'] = 'El portátil sigue llegando al servidor';
$string['starter_the_name_server_of_skola_rs_keeps_the'] = 'El servidor de nombres de skola.rs conserva el registro MX';
$string['starter_the_outside_does_not_reach_the_inside_network'] = 'El exterior no llega a la red interna';
$string['starter_the_outside_opens_the_web_server_in_the'] = 'El exterior abre el servidor web en la DMZ';
$string['starter_the_port_to_the_web_server_is_in'] = 'El puerto hacia el servidor web está en la DMZ';
$string['starter_the_proxy_balances_between_app1_and_app2'] = 'El proxy balancea entre APP1 y APP2';
$string['starter_the_proxy_blocks_igre_rs'] = 'El proxy bloquea igre.rs';
$string['starter_the_service_answers_100_requests_10_at_a'] = 'El servicio responde a 100 peticiones, 10 a la vez';
$string['starter_the_student_pc_gets_a_vlan_10_lease'] = 'El PC de estudiante obtiene concesión en VLAN 10';
$string['starter_the_student_pc_is_blocked_by_the_standard'] = 'El PC de estudiante queda bloqueado por la ACL estándar';
$string['starter_the_teacher_pc_gets_a_vlan_20_lease'] = 'El PC de profesor obtiene concesión en VLAN 20';
$string['starter_the_user_ana_can_list_the_files'] = 'La usuaria ana puede listar los archivos';
$string['starter_the_vm_web_is_bridged'] = 'La VM WEB está en modo puente';
$string['starter_the_wi_fi_network_is_protected_with_wpa2'] = 'La red Wi-Fi está protegida con WPA2';
$string['starter_the_wired_pc2_reaches_the_server_through_ap3'] = 'El PC2 cableado llega al servidor a través de AP3';
$string['starter_two_26_subnets_of_192_168_50_0'] = 'Dos subredes /26 de 192.168.50.0/24';
$string['starter_virtual_host_blog_skola_rs_with_its_documentroot'] = 'Host virtual blog.skola.rs con su DocumentRoot';
$string['starter_vlan_10_isolated_from_vlan_20'] = 'VLAN 10 aislada de la VLAN 20';
$string['starter_vlsm_plan_inside_for_and_hosts'] = 'Plan VLSM dentro de {net:base} para {num:a}, {num:b} y {num:c} hosts';
$string['starter_web1_is_published_on_port_8081'] = 'web1 está publicado en el puerto 8081';
$string['starter_web2_is_published_on_port_8082'] = 'web2 está publicado en el puerto 8082';
$string['usecodelabkey'] = 'Usar la clave de conexión de CodeLab';
$string['usecodelabkey_desc'] = 'Cuando la URL o el secreto del runner arriba están vacíos, usa el runner alojado cuya clave de conexión está configurada en el plugin CodeLab para TinyMCE (tiny_codelab). Las redes enviadas por los estudiantes se remiten a ese servicio y las comprobaciones cuentan para sus límites.';
$string['wiz_cables'] = 'Cables';
$string['wiz_devices'] = 'Dispositivos';
$string['wiz_help1'] = 'Construya la red de la que parten los estudiantes. Cada cambio se escribe en el campo Topología inicial inferior.';
$string['wiz_help2'] = 'Marque lo que los estudiantes no deben mover, eliminar ni recablear. También puede hacer clic derecho en un dispositivo o cable del lienzo.';
$string['wiz_help3'] = 'El peso de una prueba determina su parte de la nota: la nota es el peso de las pruebas superadas dividido por el peso total. Las pruebas se añaden en el constructor inferior.';
$string['wiz_load_preset'] = 'Empezar de nuevo desde la plantilla seleccionada';
$string['wiz_no_tests'] = 'Todavía no hay pruebas de calificación.';
$string['wiz_none'] = 'Ninguno.';
$string['wiz_share'] = 'Parte de la nota';
$string['wiz_step1'] = 'Topología inicial';
$string['wiz_step2'] = 'Partes bloqueadas';
$string['wiz_step3'] = 'Puntos';
$string['wiz_title'] = 'Asistente de actividad';
$string['wiz_total'] = 'Peso total';
