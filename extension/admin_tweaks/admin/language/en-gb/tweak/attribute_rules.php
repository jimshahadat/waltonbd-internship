<?php

// Loaded with the "attribute_rules" prefix: $this->text('title') reads attribute_rules_title.
$_['title']                       = 'Attribute & Attribute Group Name Rules';
$_['description']                 = 'Stops duplicate or badly named attribute groups and attributes when they are added or renamed, and suggests similar existing names while typing. Existing names are not changed; an unchanged name can always be saved.';

$_['entry_group_duplicate']       = 'Block Duplicate Attribute Group';
$_['entry_attribute_duplicate']   = 'Block Duplicate Attribute in Same Group';
$_['entry_group_chars']           = 'Block Special Characters in Attribute Group Name';
$_['entry_group_chars_regex']     = 'Not Allowed in Attribute Group Name';
$_['entry_attribute_chars']       = 'Block Special Characters in Attribute Name';
$_['entry_attribute_chars_regex'] = 'Not Allowed in Attribute Name';
$_['entry_group_first']           = 'Select Attribute Group First';
$_['entry_group_list']            = 'Show Attributes of Selected Group';
$_['help_group_list']             = 'Add / Edit Attribute: lists every attribute that already exists in the selected Attribute Group under the group field. Click a name to open it.';
$_['entry_suggest']               = 'Suggest Similar Names While Typing';
$_['help_group_first']            = 'Add / Edit Attribute: Attribute Group is moved above Attribute Name, and the name can only be typed after a group is selected, so the duplicate check and suggestions use the right group.';

$_['help_duplicate']              = 'Names are compared ignoring upper/lower case, spaces, punctuation and a plural "s": "AC Input", "ac-input" and "AC Inputs" are the same.';
$_['help_attribute_duplicate']    = 'Same comparison, only inside the selected attribute group. The same name in a different group is allowed.';
$_['help_chars_regex']            = 'Characters that are NOT allowed. Either a regex character class starting with "[", e.g. [$#@%], or just the characters, e.g. $#@%. Empty = nothing blocked.';
$_['help_suggest']                = 'Shows existing similar names under the name field (attributes: only from the selected group). Click a name to open it. Red = already exists.';

$_['text_similar']                = 'Similar existing:';
$_['text_exists']                 = 'already exists';
$_['text_no_group']               = 'Select an Attribute Group to see similar attributes.';
$_['text_select_group']           = '--- Select Attribute Group ---';
$_['text_group_first']            = 'Select an Attribute Group first, then type the Attribute Name.';
$_['text_group_list']             = 'Attributes already in this group (%s):';
$_['text_group_empty']            = 'No attributes in this group yet.';
$_['text_current']                = 'This attribute';

$_['error_warning']               = 'Warning: Please check the form carefully for errors!';
$_['error_group_duplicate']       = 'Attribute group "%s" already exists (same name ignoring case, spaces, punctuation and plural)!';
$_['error_attribute_duplicate']   = 'Attribute "%s" already exists in this attribute group (same name ignoring case, spaces, punctuation and plural)!';
$_['error_chars']                 = 'Name contains characters that are not allowed: %s';
