<?php

// Loaded with the "user_status" prefix: $this->text('title') reads user_status_title.
$_['title']                = 'User Status Column';
$_['description']          = 'Adds a Status column to System > Users > Users showing whether each admin user is enabled, with an optional on/off switch to change it from the list.';

$_['entry_display']        = 'Display As';
$_['entry_position']       = 'Column Position';
$_['entry_toggle_groups']  = 'Who Can Toggle';

$_['help_display']         = 'Badge is read-only. Switch lets permitted users enable or disable an account directly from the list.';
$_['help_position']        = 'Where the Status column is placed in the user list.';
$_['help_toggle_groups']   = 'Only used with the Switch display. Leave all unticked to allow every user group that has modify permission on Users.';

$_['text_badge']           = 'Badge (read-only)';
$_['text_switch']          = 'Switch (toggle from list)';
$_['text_after_username']  = 'After Username';
$_['text_after_user_group'] = 'After User Group';
$_['text_before_action']   = 'Before Action';

$_['column_status']        = 'Status';
$_['text_enabled']         = 'Enabled';
$_['text_disabled']        = 'Disabled';
$_['text_success_enabled'] = 'Success: User %s has been enabled!';
$_['text_success_disabled'] = 'Success: User %s has been disabled!';

$_['error_inactive']       = 'Warning: The User Status tweak is not enabled!';
$_['error_permission']     = 'Warning: You do not have permission to change user status!';
$_['error_self']           = 'Warning: You cannot disable your own account!';
$_['error_user']           = 'Warning: User not found!';
