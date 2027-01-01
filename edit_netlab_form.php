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
 * Editing form for NetLab questions.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojevic
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * NetLab question editing form definition.
 *
 * @package    qtype_netlab
 * @copyright  2026 Boban Blagojevic
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_netlab_edit_form extends question_edit_form {
    /**
     * Add NetLab-specific form fields.
     *
     * @param MoodleQuickForm $mform
     */
    protected function definition_inner($mform) {
        global $PAGE;
        $PAGE->requires->js_call_amd('qtype_netlab/form_presets-lazy', 'init');
        $PAGE->requires->js_call_amd('qtype_netlab/test_builder-lazy', 'init');
        $PAGE->requires->js_call_amd('qtype_netlab/activity_wizard-lazy', 'init');
        $groups = [
            get_string('ui_group_rm3', 'filter_netlab') => [
                'topology_bus' => get_string('preset_topology_bus', 'qtype_netlab'),
                'topology_ring' => get_string('preset_topology_ring', 'qtype_netlab'),
                'topology_star' => get_string('preset_topology_star', 'qtype_netlab'),
                'topology_extended_star' => get_string('preset_topology_extended_star', 'qtype_netlab'),
                'topology_mesh' => get_string('preset_topology_mesh', 'qtype_netlab'),
                'syslog_tftp_mail_sniffer' => get_string('preset_ops_sniffer', 'qtype_netlab'),
                'tcp_handshake' => get_string('preset_tcp_handshake', 'qtype_netlab'),
                'udp_dns' => get_string('preset_udp_dns', 'qtype_netlab'),
                'basic_lan' => get_string('preset_basic_lan', 'qtype_netlab'),
                'ipv4_classes' => get_string('preset_ipv4_classes', 'qtype_netlab'),
                'public_private_nat' => get_string('preset_public_private_nat', 'qtype_netlab'),
                'subnet_fixed' => get_string('preset_subnet_fixed', 'qtype_netlab'),
                'vlsm_three_subnets' => get_string('preset_vlsm', 'qtype_netlab'),
                'subnet_vlsm_personal' => get_string('preset_subnet_vlsm_personal', 'qtype_netlab'),
                'cable_choice' => get_string('preset_cable_choice', 'qtype_netlab'),
                'cable_straight' => get_string('preset_cable_straight', 'qtype_netlab'),
                'cable_crossover' => get_string('preset_cable_crossover', 'qtype_netlab'),
                'cable_troubleshoot' => get_string('preset_cable_troubleshoot', 'qtype_netlab'),
                'connect_two_lans' => get_string('preset_connect_two_lans', 'qtype_netlab'),
                'router_on_a_stick' => get_string('preset_roas', 'qtype_netlab'),
                'wifi_wpa2_dhcp' => get_string('preset_wifi', 'qtype_netlab'),
                'ap_modes' => get_string('preset_ap_modes', 'qtype_netlab'),
                'troubleshooting_lab' => get_string('preset_troubleshooting', 'qtype_netlab'),
                'troubleshooting_vlan' => get_string('preset_troubleshooting_vlan', 'qtype_netlab'),
                'vm_network_modes' => get_string('preset_vm_network_modes', 'qtype_netlab'),
                'vm_bridged_service' => get_string('preset_vm_bridged_service', 'qtype_netlab'),
                'vm_nat_forward' => get_string('preset_vm_nat_forward', 'qtype_netlab'),
                'vm_internal_lab' => get_string('preset_vm_internal_lab', 'qtype_netlab'),
                'vm_vs_container' => get_string('preset_vm_vs_container', 'qtype_netlab'),
                'dns_hierarchy' => get_string('preset_dns_hierarchy', 'qtype_netlab'),
                'dns_mail_mx' => get_string('preset_dns_mail_mx', 'qtype_netlab'),
                'troubleshooting_dns' => get_string('preset_troubleshooting_dns', 'qtype_netlab'),
                'dhcp_dora' => get_string('preset_dhcp_dora', 'qtype_netlab'),
                'troubleshooting_dhcp' => get_string('preset_troubleshooting_dhcp', 'qtype_netlab'),
                'http_vhosts' => get_string('preset_http_vhosts', 'qtype_netlab'),
                'reverse_proxy' => get_string('preset_reverse_proxy', 'qtype_netlab'),
                'http_load_test' => get_string('preset_http_load_test', 'qtype_netlab'),
                'file_service_ftp' => get_string('preset_file_service_ftp', 'qtype_netlab'),
                'email_imap' => get_string('preset_email_imap', 'qtype_netlab'),
                'capstone_school' => get_string('preset_school', 'qtype_netlab'),
                'capstone_cafe' => get_string('preset_capstone_cafe', 'qtype_netlab'),
            ],
            get_string('ui_group_zis', 'filter_netlab') => [
                'port_security_ssh' => get_string('preset_portsec_ssh', 'qtype_netlab'),
                'standard_acl' => get_string('preset_std_acl', 'qtype_netlab'),
                'extended_acl_http' => get_string('preset_acl_http', 'qtype_netlab'),
                'static_nat_dmz' => get_string('preset_static_nat', 'qtype_netlab'),
                'firewall_dmz' => get_string('preset_firewall_dmz', 'qtype_netlab'),
                'port_scan_ids' => get_string('preset_port_scan_ids', 'qtype_netlab'),
                'arp_mitm' => get_string('preset_arp_mitm', 'qtype_netlab'),
                'dhcp_snooping' => get_string('preset_dhcp_snooping', 'qtype_netlab'),
                'proxy_filter' => get_string('preset_proxy_filter', 'qtype_netlab'),
                'wifi_hardening' => get_string('preset_wifi_hardening', 'qtype_netlab'),
            ],
            get_string('ui_group_other', 'filter_netlab') => [
                'static_routing' => get_string('preset_static_routing', 'qtype_netlab'),
                'vlan_trunk_two_switches' => get_string('preset_vlan_trunk', 'qtype_netlab'),
                'l3_switch_svi' => get_string('preset_l3_svi', 'qtype_netlab'),
                'stp_triangle' => get_string('preset_stp', 'qtype_netlab'),
                'ospf_triangle' => get_string('preset_ospf', 'qtype_netlab'),
                'nat_pat_isp' => get_string('preset_nat_pat', 'qtype_netlab'),
                'dhcp_dns_http_acl' => get_string('preset_dhcp_web', 'qtype_netlab'),
                'ipv6_dual_stack' => get_string('preset_ipv6', 'qtype_netlab'),
                'hsrp_failover' => get_string('preset_hsrp', 'qtype_netlab'),
                'etherchannel_lacp' => get_string('preset_etherchannel', 'qtype_netlab'),
                'ripv2_chain' => get_string('preset_ripv2', 'qtype_netlab'),
                'ebgp_two_as' => get_string('preset_ebgp', 'qtype_netlab'),
                'gre_tunnel_isp' => get_string('preset_gre', 'qtype_netlab'),
                'eigrp_triangle' => get_string('preset_eigrp', 'qtype_netlab'),
                'cdp_lldp_discovery' => get_string('preset_cdp_lldp', 'qtype_netlab'),
                'ospfv3_ipv6' => get_string('preset_ospfv3', 'qtype_netlab'),
                'inter_vlan_traditional' => get_string('preset_intervlan', 'qtype_netlab'),
                'vrrp_failover' => get_string('preset_vrrp', 'qtype_netlab'),
            ],
        ];
        $mform->addElement('selectgroups', 'preset', get_string('preset', 'qtype_netlab'), $groups);
        $mform->setDefault('preset', 'troubleshooting_lab');

        $mform->addElement('advcheckbox', 'allowtopologyedit', get_string('allowtopologyedit', 'qtype_netlab'));
        $mform->setDefault('allowtopologyedit', 1);

        $mform->addElement(
            'textarea',
            'initialtopology',
            get_string('initialtopology', 'qtype_netlab'),
            ['rows' => 6, 'cols' => 70]
        );
        $mform->setType('initialtopology', PARAM_RAW);

        $defaulttests = json_encode([
            [
                'id' => 'T1', 'type' => 'interface', 'device' => 'R1', 'iface' => 'g0/1',
                'expectUp' => true, 'weight' => 1, 'label' => 'Enable R1 g0/1',
            ],
            [
                'id' => 'T2', 'type' => 'ping', 'src' => 'PC1', 'dst' => '192.168.20.10',
                'expectSuccess' => true, 'weight' => 2, 'label' => 'PC1 pings PC2',
            ],
        ], JSON_PRETTY_PRINT);
        $mform->addElement('textarea', 'gradingtests', get_string('gradingtests', 'qtype_netlab'), ['rows' => 8, 'cols' => 70]);
        $mform->setType('gradingtests', PARAM_RAW);
        $mform->setDefault('gradingtests', $defaulttests);
        $mform->addElement('static', 'personalvalues', '', get_string('personalvalues', 'qtype_netlab'));

        $mform->addElement(
            'advcheckbox',
            'aihints',
            get_string('aihints', 'qtype_netlab'),
            get_string('aihints_desc', 'qtype_netlab')
        );
        $mform->addHelpButton('aihints', 'aihints', 'qtype_netlab');
        $mform->setDefault('aihints', 0);

        $this->add_combined_feedback_fields(true);
        $this->add_interactive_settings(true, true);
    }

    /**
     * Fill the feedback and hint editors with the saved texts.
     *
     * @param object $question
     * @return object
     */
    protected function data_preprocessing($question) {
        $question = parent::data_preprocessing($question);
        $question = $this->data_preprocessing_combined_feedback($question, true);
        return $this->data_preprocessing_hints($question, true, true);
    }

    /**
     * Validate JSON fields in the question editing form.
     *
     * @param array $data
     * @param array $files
     * @return array
     */
    public function validation($data, $files): array {
        $errors = parent::validation($data, $files);
        $topo = trim((string) ($data['initialtopology'] ?? ''));
        if ($topo !== '') {
            $decoded = json_decode($topo, true);
            if (!is_array($decoded) || !isset($decoded['devices']) || !is_array($decoded['devices'])) {
                $errors['initialtopology'] = get_string('error_invalidtopology', 'qtype_netlab');
            }
        }
        $tests = trim((string) ($data['gradingtests'] ?? ''));
        if ($tests !== '') {
            $decoded = json_decode($tests, true);
            if (!is_array($decoded) || (count($decoded) > 0 && !array_is_list($decoded))) {
                $errors['gradingtests'] = get_string('error_invalidtests', 'qtype_netlab');
            }
        }
        return $errors;
    }

    /**
     * Question type identifier.
     *
     * @return string
     */
    public function qtype(): string {
        return 'netlab';
    }
}
