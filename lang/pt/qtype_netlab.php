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
 * Strings for component 'qtype_netlab', language 'pt'.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['allowtopologyedit'] = 'Permitir que os estudantes adicionem/removam dispositivos e cabos';
$string['builder_addtest'] = '+ Adicionar teste de avaliação';
$string['builder_labelplaceholder'] = 'Descrição do teste';
$string['builder_remove'] = 'Remover';
$string['builder_runtests'] = 'Testar avaliação';
$string['builder_togglejson'] = 'Alternar JSON bruto';
$string['builder_weight'] = 'Peso';
$string['cachedef_grades'] = 'Notas NetLab verificadas pelo runner no servidor';
$string['error_invalidtests'] = 'As asserções de avaliação devem ser um array JSON válido.';
$string['error_invalidtopology'] = 'A topologia inicial personalizada deve ser um JSON netlab/v1 válido com um array devices.';
$string['gradingtests'] = 'Asserções de avaliação (JSON)';
$string['initialtopology'] = 'Topologia inicial personalizada (netlab/v1 JSON, opcional)';
$string['noresponse'] = 'Nenhuma configuração de rede enviada';
$string['personalvalues'] = 'Valores pessoais por estudante: {net:base/22} gera uma rede aleatória, {num:hosts:50-200} um número aleatório; referencie-os novamente como {net:base}, {num:hosts}, {mask:base} e {host:base+1}. Funcionam no texto da questão, na topologia inicial e nas asserções de avaliação.';
$string['pleaseconfigurenetwork'] = 'Por favor, interaja com o simulador de rede antes de enviar.';
$string['pluginname'] = 'Simulação de redes NetLab';
$string['pluginname_help'] = 'Os estudantes constroem, configuram ou diagnosticam uma rede de computadores interativa (GUI + CLI de SO de rede) e são avaliados automaticamente em conectividade, sub-redes VLSM e estado de protocolos.';
$string['pluginnameadding'] = 'Adicionando uma questão de simulação de redes NetLab';
$string['pluginnameediting'] = 'Editando uma questão de simulação de redes NetLab';
$string['pluginnamesummary'] = 'Questão interativa de simulação de redes de computadores com avaliação automática.';
$string['preset'] = 'Modelo de topologia base';
$string['preset_acl_http'] = 'ACL estendida (bloquear HTTP, permitir Ping)';
$string['preset_ap_modes'] = 'Modos de ponto de acesso: AP, Repetidor, Cliente';
$string['preset_arp_mitm'] = 'ARP Spoofing e inspeção ARP';
$string['preset_basic_lan'] = 'LAN básica (Switch + 3 PCs)';
$string['preset_cable_choice'] = 'Escolha de cabo: comprimento e interferência';
$string['preset_cable_crossover'] = 'Crimpagem de cabo: Crossover';
$string['preset_cable_straight'] = 'Crimpagem de cabo: Direto (Straight-Through)';
$string['preset_cable_troubleshoot'] = 'Testador de cabos: encontrar o cabo defeituoso';
$string['preset_capstone_cafe'] = 'Projeto: uma lan house';
$string['preset_cdp_lldp'] = 'Descoberta de vizinhos CDP e LLDP';
$string['preset_connect_two_lans'] = 'Conectar duas LANs com um roteador';
$string['preset_dhcp_dora'] = 'DHCP: mensagens DORA e uma reserva';
$string['preset_dhcp_snooping'] = 'Servidor DHCP invasor e DHCP Snooping';
$string['preset_dhcp_web'] = 'DHCP Relay + DNS + HTTP + ACL';
$string['preset_dns_hierarchy'] = 'Hierarquia DNS: raiz, .rs, skola.rs';
$string['preset_dns_mail_mx'] = 'Registro DNS MX e e-mail';
$string['preset_ebgp'] = 'eBGP entre dois sistemas autônomos';
$string['preset_eigrp'] = 'Roteamento dinâmico EIGRP (AS 100)';
$string['preset_email_imap'] = 'Serviços de usuário: IMAP ao lado de POP3';
$string['preset_etherchannel'] = 'Agregação de enlaces EtherChannel (LACP)';
$string['preset_file_service_ftp'] = 'Serviço de arquivos: FTP (ativo e passivo)';
$string['preset_firewall_dmz'] = 'Firewall e DMZ: publicar apenas o servidor web';
$string['preset_gre'] = 'Túnel GRE (site a site sobre ISP)';
$string['preset_hsrp'] = 'Redundância de gateway HSRP (Ativo/Reserva)';
$string['preset_http_load_test'] = 'Teste de carga de um serviço web';
$string['preset_http_vhosts'] = 'Servidor web: hosts virtuais e log de acesso';
$string['preset_intervlan'] = 'Roteamento Inter-VLAN tradicional (um cabo por VLAN)';
$string['preset_ipv4_classes'] = 'Classes de endereços IPv4 A, B e C';
$string['preset_ipv6'] = 'IPv6 pilha dupla + NDP + EUI-64';
$string['preset_l3_svi'] = 'Roteamento Inter-VLAN em switch L3 (SVI)';
$string['preset_nat_pat'] = 'NAT / PAT Overload para o ISP';
$string['preset_ops_sniffer'] = 'Analisador de pacotes + Syslog + TFTP + E-mail';
$string['preset_ospf'] = 'OSPFv2 (3 roteadores)';
$string['preset_ospfv3'] = 'Roteamento IPv6: OSPFv3 e SLAAC';
$string['preset_port_scan_ids'] = 'Varredura de portas e um IDS';
$string['preset_portsec_ssh'] = 'Port Security + gerenciamento SSH';
$string['preset_proxy_filter'] = 'Um servidor proxy que filtra domínios';
$string['preset_public_private_nat'] = 'Endereços públicos e privados: por que NAT';
$string['preset_reverse_proxy'] = 'Proxy reverso e balanceamento de carga';
$string['preset_ripv2'] = 'Roteamento dinâmico RIPv2 (contagem de saltos)';
$string['preset_roas'] = 'VLAN + Router-on-a-Stick';
$string['preset_school'] = 'Projeto: escola pequena (VLAN + DHCP + NAT + ACL)';
$string['preset_static_nat'] = 'NAT estático (servidor web atrás do roteador)';
$string['preset_static_routing'] = 'Roteamento estático (2 roteadores, 3 redes)';
$string['preset_std_acl'] = 'ACL padrão (apenas o administrador alcança o servidor)';
$string['preset_stp'] = 'STP (802.1D) prevenção de loops';
$string['preset_subnet_fixed'] = 'Sub-redes: máscara de tamanho fixo';
$string['preset_subnet_vlsm_personal'] = 'Sub-redes: plano VLSM com valores pessoais';
$string['preset_tcp_handshake'] = 'TCP: aperto de mão em três vias';
$string['preset_topology_bus'] = 'Topologia: barramento';
$string['preset_topology_extended_star'] = 'Topologia: estrela estendida';
$string['preset_topology_mesh'] = 'Topologia: malha completa';
$string['preset_topology_ring'] = 'Topologia: anel';
$string['preset_topology_star'] = 'Topologia: estrela';
$string['preset_troubleshooting'] = 'Diagnóstico 1 (Roteador e gateway)';
$string['preset_troubleshooting_dhcp'] = 'Diagnóstico DHCP: Relay, pool e gateway';
$string['preset_troubleshooting_dns'] = 'Diagnóstico DNS: um registro errado';
$string['preset_troubleshooting_vlan'] = 'Diagnóstico 2 (VLAN e Trunk)';
$string['preset_udp_dns'] = 'UDP: consulta DNS sem handshake';
$string['preset_vlan_trunk'] = 'VLAN + Trunk 802.1Q (2 switches)';
$string['preset_vlsm'] = 'Sub-redes VLSM (/26, /27, /30)';
$string['preset_vm_bridged_service'] = 'Diagnóstico VM: um servidor web que a LAN não vê';
$string['preset_vm_internal_lab'] = 'Conectando VMs: uma rede interna com DHCP';
$string['preset_vm_nat_forward'] = 'Uma VM atrás de NAT: redirecionamento de portas';
$string['preset_vm_network_modes'] = 'Máquinas virtuais: modos de rede';
$string['preset_vm_vs_container'] = 'VMs e contêineres: kernel compartilhado e mapeamento de portas';
$string['preset_vrrp'] = 'Redundância de gateway VRRP (Mestre/Backup)';
$string['preset_wifi'] = 'Wi-Fi (WPA2-PSK) + DHCP + servidor web';
$string['preset_wifi_hardening'] = 'Fortalecimento de rede Wi-Fi: WEP, SSID oculto, filtro MAC';
$string['privacy:metadata'] = 'O tipo de questão NetLab não armazena nenhum dado pessoal fora das tentativas padrão de questões do Moodle.';
$string['privacy:metadata:runner'] = 'Quando um CodeLab Runner é configurado para verificação de prova ou a chave de conexão do CodeLab é usada, o JSON da topologia enviada é remetido para avaliação determinística.';
$string['privacy:metadata:runner:site'] = 'Um identificador curto do site Moodle, criado a partir do seu endereço ou informado na chave de conexão.';
$string['privacy:metadata:runner:topology'] = 'O JSON da topologia NetLab enviada.';
$string['runnersecret'] = 'Segredo compartilhado do runner';
$string['runnersecret_desc'] = 'Segredo HMAC-SHA256 compartilhado com o serviço CodeLab Runner.';
$string['runnertimeout'] = 'Tempo limite do runner (segundos)';
$string['runnertimeout_desc'] = 'Tempo máximo em segundos para aguardar o runner NetLab no servidor.';
$string['runnerurl'] = 'URL do CodeLab Runner (opcional)';
$string['runnerurl_desc'] = 'Endereço de um CodeLab Runner 0.45.0 ou superior (POST /netlab/grade). Ele simula a rede enviada no servidor, de modo que ping, roteamento e outras verificações dinâmicas não dependam do navegador do estudante. Se o runner não responder, os resultados do navegador são usados. Deixe vazio para usar apenas esses resultados, salvo se a chave de conexão do CodeLab for usada (abaixo).';
$string['starter_192_168_1_200_is_reserved_for_pc2'] = '192.168.1.200 está reservado para PC2';
$string['starter_a_scan_of_the_server_is_detected'] = 'Uma varredura do servidor é detectada';
$string['starter_a_shielded_or_optical_cable_next_to_the'] = 'Um cabo blindado ou óptico próximo aos motores';
$string['starter_adminpc_authenticates_via_ssh'] = 'AdminPC autentica-se via SSH';
$string['starter_arp_inspection_is_on'] = 'A inspeção ARP está ativada';
$string['starter_arp_spoofing_of_pc1_fails'] = 'O ARP spoofing contra PC1 falha';
$string['starter_assign_sw2_fa0_1_to_vlan_10'] = 'Atribuir SW2 fa0/1 à VLAN 10';
$string['starter_dns_resolves_www_tsp_edu_rs'] = 'DNS resolve www.tsp.edu.rs';
$string['starter_domaci_txt_is_uploaded_to_the_ftp_server'] = 'domaci.txt foi enviado ao servidor FTP';
$string['starter_enable_r1_g0_1'] = 'Habilitar R1 g0/1';
$string['starter_enable_trunk_sw2_g0_1'] = 'Habilitar trunk em SW2 g0/1';
$string['starter_ext_opens_the_web_server_through_static_nat'] = 'EXT abre o servidor web via NAT estático';
$string['starter_hq_pc_pings_branch_pc_through_gre_tunnel0'] = 'HQ-PC faz ping em Branch-PC pelo túnel GRE Tunnel0';
$string['starter_http_200_ok_from_webserver'] = 'HTTP 200 OK de WebServer';
$string['starter_http_blocked_by_extended_acl'] = 'HTTP bloqueado pela ACL estendida';
$string['starter_icmp_ping_permitted'] = 'Ping ICMP permitido';
$string['starter_inter_vlan_ping_pc1_pc2'] = 'Ping Inter-VLAN PC1 -> PC2';
$string['starter_ipv6_ping_pc1_pc2'] = 'Ping IPv6 PC1 -> PC2';
$string['starter_ipv6_ping_pc1_pc2_over_ospfv3'] = 'Ping IPv6 PC1 -> PC2 sobre OSPFv3';
$string['starter_lap_gets_an_address_over_wi_fi'] = 'LAP obtém um endereço via Wi-Fi';
$string['starter_lap_uses_the_repeater_ap2'] = 'LAP usa o repetidor AP2';
$string['starter_laptop1_associated_with_wifi_ap'] = 'Laptop1 associado a WiFi-AP';
$string['starter_laptop1_gets_dhcp_lease_over_wi_fi'] = 'Laptop1 obtém concessão DHCP via Wi-Fi';
$string['starter_laptop1_reaches_web_portal'] = 'Laptop1 alcança o portal web';
$string['starter_loop_free_l2_connectivity'] = 'Conectividade L2 sem loops';
$string['starter_mx_record_of_skola_rs_points_to_mail'] = 'O registro MX de skola.rs aponta para mail.skola.rs';
$string['starter_non_overlapping_vlsm_allocation_inside_192_168_10'] = 'Alocação VLSM sem sobreposição dentro de 192.168.10.0/24';
$string['starter_optical_fiber_between_the_buildings'] = 'Fibra óptica entre os prédios';
$string['starter_ospf_prefers_gigabit_path_via_r2'] = 'OSPF prefere o caminho Gigabit via R2';
$string['starter_pat_is_configured_on_r1'] = 'PAT está configurado em R1';
$string['starter_pc1_cable_is_straight_through_t568b'] = 'O cabo de PC1 é direto T568B';
$string['starter_pc1_does_not_see_the_vm_behind_nat'] = 'PC1 não vê a VM atrás de NAT';
$string['starter_pc1_gets_a_page_through_the_proxy'] = 'PC1 obtém uma página através do proxy';
$string['starter_pc1_gets_an_address'] = 'PC1 obtém um endereço';
$string['starter_pc1_gets_dhcp_lease_via_relay'] = 'PC1 obtém concessão DHCP via Relay';
$string['starter_pc1_opens_blog_skola_rs'] = 'PC1 abre blog.skola.rs';
$string['starter_pc1_opens_the_school_site'] = 'PC1 abre o site da escola';
$string['starter_pc1_opens_the_web_page_over_tcp'] = 'PC1 abre a página web sobre TCP';
$string['starter_pc1_opens_the_web_server_of_the_vm'] = 'PC1 abre o servidor web da VM';
$string['starter_pc1_opens_the_web_server_through_the_host'] = 'PC1 abre o servidor web através do host';
$string['starter_pc1_opens_web2_through_the_host'] = 'PC1 abre web2 através do host';
$string['starter_pc1_opens_www_skola_rs'] = 'PC1 abre www.skola.rs';
$string['starter_pc1_pings_pc2'] = 'PC1 faz ping em PC2';
$string['starter_pc1_pings_pc2_across_etherchannel'] = 'PC1 faz ping em PC2 através do EtherChannel';
$string['starter_pc1_pings_pc2_in_vlan_10'] = 'PC1 faz ping em PC2 na VLAN 10';
$string['starter_pc1_pings_pc2_via_ripv2'] = 'PC1 faz ping em PC2 via RIPv2';
$string['starter_pc1_pings_pc3'] = 'PC1 faz ping em PC3';
$string['starter_pc1_pings_pc3_over_eigrp_routes'] = 'PC1 faz ping em PC3 por rotas EIGRP';
$string['starter_pc1_reaches_coresrv_through_the_vrrp_gateway'] = 'PC1 alcança CoreSrv pelo gateway VRRP';
$string['starter_pc1_reaches_coresrv_via_vip'] = 'PC1 alcança CoreSrv via VIP';
$string['starter_pc1_reaches_isp'] = 'PC1 alcança o ISP';
$string['starter_pc1_reaches_opsserver'] = 'PC1 alcança OpsServer';
$string['starter_pc1_reaches_r2_through_both_switches'] = 'PC1 alcança R2 através de ambos os switches';
$string['starter_pc1_reaches_the_isp_through_pat'] = 'PC1 alcança o ISP via PAT';
$string['starter_pc1_reaches_the_mail_server'] = 'PC1 alcança o servidor de e-mail';
$string['starter_pc1_reaches_the_provider'] = 'PC1 alcança o provedor';
$string['starter_pc1_reaches_the_server_behind_the_router'] = 'PC1 alcança o servidor atrás do roteador';
$string['starter_pc1_resolves_mail_skola_rs'] = 'PC1 resolve mail.skola.rs';
$string['starter_pc1_resolves_the_name_over_udp'] = 'PC1 resolve o nome sobre UDP';
$string['starter_pc1_resolves_www_skola_rs_through_the_resolver'] = 'PC1 resolve www.skola.rs pelo resolvedor';
$string['starter_pc1_sees_the_bridged_vm'] = 'PC1 vê a VM em modo ponte';
$string['starter_pc1_still_reaches_the_gateway'] = 'PC1 ainda alcança o gateway';
$string['starter_pc2_gets_an_address'] = 'PC2 obtém um endereço';
$string['starter_pc_a1_has_a_private_class_a_address'] = 'PC-A1 tem um endereço privado de classe A';
$string['starter_pc_a_pings_pc_b'] = 'PC-A faz ping em PC-B';
$string['starter_pc_as1_reaches_cloudsrv'] = 'PC-AS1 alcança CloudSrv';
$string['starter_pc_b1_has_a_private_class_b_address'] = 'PC-B1 tem um endereço privado de classe B';
$string['starter_pc_c1_has_a_private_class_c_address'] = 'PC-C1 tem um endereço privado de classe C';
$string['starter_port_8080_of_the_host_leads_to_port'] = 'A porta 8080 do host leva à porta 80 de WEB';
$string['starter_r1_establishes_ebgp_peer_with_isp'] = 'R1 estabelece vizinhança eBGP com o ISP';
$string['starter_r1_forms_2_full_ospf_neighbors'] = 'R1 forma 2 vizinhos OSPF FULL';
$string['starter_r1_g0_0_is_up_with_192_168'] = 'R1 g0/0 está ativa com 192.168.10.1';
$string['starter_r1_g0_1_is_up_with_192_168'] = 'R1 g0/1 está ativa com 192.168.20.1';
$string['starter_r1_is_hsrp_active'] = 'R1 é HSRP Active';
$string['starter_r1_records_pat_translation'] = 'R1 registra a tradução PAT';
$string['starter_r1_translates_the_addresses_of_the_cafe'] = 'R1 traduz os endereços da lan house';
$string['starter_route_passes_via_r2'] = 'A rota passa por R2';
$string['starter_same_vlan_10_connectivity'] = 'Conectividade na mesma VLAN (10)';
$string['starter_sniffer1_captures_traffic'] = 'Sniffer1 captura tráfego';
$string['starter_snooping_trusts_only_the_port_of_the_real'] = 'Snooping confia apenas na porta do servidor real';
$string['starter_students_reach_the_internet_through_pat'] = 'Os estudantes alcançam a Internet via PAT';
$string['starter_svi_inter_vlan_ping'] = 'Ping Inter-VLAN por SVI';
$string['starter_sw1_is_stp_root_bridge'] = 'SW1 é ponte raiz STP';
$string['starter_teachers_reach_the_school_server'] = 'Os professores alcançam o servidor da escola';
$string['starter_the_a_record_of_www_skola_rs_is'] = 'O registro A de www.skola.rs está corrigido';
$string['starter_the_access_point_uses_wpa2'] = 'O ponto de acesso usa WPA2';
$string['starter_the_admin_pc_reaches_the_server'] = 'O PC administrador alcança o servidor';
$string['starter_the_cable_is_a_crossover_cable'] = 'O cabo é um cabo crossover';
$string['starter_the_class_a_pair_talks'] = 'O par de classe A se comunica';
$string['starter_the_class_b_pair_talks'] = 'O par de classe B se comunica';
$string['starter_the_class_c_pair_talks'] = 'O par de classe C se comunica';
$string['starter_the_client_vm_gets_an_address'] = 'A VM cliente obtém um endereço';
$string['starter_the_client_vm_is_on_the_internal_network'] = 'A VM cliente está na rede interna lab';
$string['starter_the_ids_of_sw1_is_on'] = 'O IDS de SW1 está ativado';
$string['starter_the_internal_vms_see_each_other'] = 'As VMs internas se veem entre si';
$string['starter_the_laptop_still_reaches_the_server'] = 'O notebook ainda alcança o servidor';
$string['starter_the_name_server_of_skola_rs_keeps_the'] = 'O servidor de nomes de skola.rs mantém o registro MX';
$string['starter_the_outside_does_not_reach_the_inside_network'] = 'O exterior não alcança a rede interna';
$string['starter_the_outside_opens_the_web_server_in_the'] = 'O exterior abre o servidor web na DMZ';
$string['starter_the_port_to_the_web_server_is_in'] = 'A porta para o servidor web está na DMZ';
$string['starter_the_proxy_balances_between_app1_and_app2'] = 'O proxy balanceia entre APP1 e APP2';
$string['starter_the_proxy_blocks_igre_rs'] = 'O proxy bloqueia igre.rs';
$string['starter_the_service_answers_100_requests_10_at_a'] = 'O serviço responde a 100 requisições, 10 por vez';
$string['starter_the_student_pc_gets_a_vlan_10_lease'] = 'O PC do estudante obtém concessão na VLAN 10';
$string['starter_the_student_pc_is_blocked_by_the_standard'] = 'O PC do estudante é bloqueado pela ACL padrão';
$string['starter_the_teacher_pc_gets_a_vlan_20_lease'] = 'O PC do professor obtém concessão na VLAN 20';
$string['starter_the_user_ana_can_list_the_files'] = 'A usuária ana pode listar os arquivos';
$string['starter_the_vm_web_is_bridged'] = 'A VM WEB está em modo ponte';
$string['starter_the_wi_fi_network_is_protected_with_wpa2'] = 'A rede Wi-Fi está protegida com WPA2';
$string['starter_the_wired_pc2_reaches_the_server_through_ap3'] = 'O PC2 cabeado alcança o servidor através de AP3';
$string['starter_two_26_subnets_of_192_168_50_0'] = 'Duas sub-redes /26 de 192.168.50.0/24';
$string['starter_virtual_host_blog_skola_rs_with_its_documentroot'] = 'Host virtual blog.skola.rs com seu DocumentRoot';
$string['starter_vlan_10_isolated_from_vlan_20'] = 'VLAN 10 isolada da VLAN 20';
$string['starter_vlsm_plan_inside_for_and_hosts'] = 'Plano VLSM dentro de {net:base} para {num:a}, {num:b} e {num:c} hosts';
$string['starter_web1_is_published_on_port_8081'] = 'web1 está publicado na porta 8081';
$string['starter_web2_is_published_on_port_8082'] = 'web2 está publicado na porta 8082';
$string['usecodelabkey'] = 'Usar a chave de conexão do CodeLab';
$string['usecodelabkey_desc'] = 'Quando a URL ou o segredo do runner acima está vazio, usa o runner hospedado cuja chave de conexão está definida no plugin CodeLab para TinyMCE (tiny_codelab). As redes enviadas pelos estudantes são então enviadas a esse serviço e as verificações contam para seus limites.';
$string['wiz_cables'] = 'Cabos';
$string['wiz_devices'] = 'Dispositivos';
$string['wiz_help1'] = 'Construa a rede da qual os estudantes partem. Cada alteração é gravada no campo Topologia inicial abaixo.';
$string['wiz_help2'] = 'Marque o que os estudantes não devem mover, excluir ou recabear. Você também pode clicar com o botão direito em um dispositivo ou cabo na tela.';
$string['wiz_help3'] = 'O peso de um teste define quanto da nota ele representa: a nota é o peso dos testes aprovados dividido pelo peso total. Os testes são adicionados no construtor abaixo.';
$string['wiz_load_preset'] = 'Recomeçar a partir do modelo selecionado';
$string['wiz_no_tests'] = 'Nenhum teste de avaliação ainda.';
$string['wiz_none'] = 'Nenhum.';
$string['wiz_share'] = 'Parcela da nota';
$string['wiz_step1'] = 'Topologia inicial';
$string['wiz_step2'] = 'Partes bloqueadas';
$string['wiz_step3'] = 'Pontos';
$string['wiz_title'] = 'Assistente de atividade';
$string['wiz_total'] = 'Peso total';
