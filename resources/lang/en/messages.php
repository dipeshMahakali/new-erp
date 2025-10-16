
<?php
return [
  'register' => [
    'error' => 'Something went wrong while registering. Please try again.',
    'unapproved' => 'Your account has been created and is pending approval by an administrator.'
  ],
  'login' => [
    'failed' => 'Invalid login credentials.',
    'success' => 'Login successful.',
    'unapproved' => 'Your account is pending approval by an administrator.',
    'inactive' => 'Your account is inactive. Please contact administrator.',
  ],
  'common' => [
    'unexpected_error' => 'Something went wrong. Please try again later.',
    'not_found' => 'The requested resource was not found.',
    'uuid' => 'This entry has already been processed. Please refresh the page to create a new one.',
    'company_id_missing' => 'Company ID is missing.',
    'data_not_found' => 'No data found.',
    'data_found' => 'Data found successfully.',
  ],
  'request' => [
    'invalid' => 'Invalid request. Please check your input and try again.',
    'type' => 'Invalid request type. Please use AJAX.',
  ],

  //Master Module 
  'tax_category' => [
    'exists' => 'Tax Category already exists.',
    'not_found' => 'Tax Category not found.',
    'created' => 'Tax Category created successfully.',
    'updated' => 'Tax Category updated successfully.',
    'deleted' => 'Tax Category deleted successfully.',
    'restored' => 'Tax Category restored successfully.',

    'delete_error' => 'Cannot delete Tax Category as it is associated with other records.',
    'has_accounts' => 'Cannot delete Tax Category as it is associated with Account Master.',
  ],
  'account' => [
    'exists' => 'Account already exists.',
    'not_found' => 'Account not found.',
    'created' => 'Account created successfully.',
    'updated' => 'Account updated successfully.',
    'deleted' => 'Account deleted successfully.',
    'delete_error' => 'Cannot delete Account as it is associated with other records.',
  ],
  'bank_configuration' => [
    'exists' => 'Bank Config already exists.',
    'not_found' => 'Bank Config not found.',
    'created' => 'Bank Config created successfully.',
    'updated' => 'Bank Config updated successfully.',
    'deleted' => 'Bank Config deleted successfully.',
    'restored' => 'Bank Config restored successfully.',
    'delete_error' => 'Cannot delete Bank Config as it is associated with other records.',
  ],
  'user_profile' => [
    'exists' => 'User already exists.',
    'not_found' => 'User not found.',
    'created' => 'User created successfully.',
    'updated' => 'User updated successfully.',
    'deleted' => 'User deleted successfully.',
    'delete_error' => 'Cannot delete User as it is associated with other records.',
  ],
  'account_group' => [
    'exists' => 'Account Group already exists.',
    'not_found' => 'Account Group not found.',
    'created' => 'Account Group created successfully.',
    'updated' => 'Account Group updated successfully.',
    'deleted' => 'Account Group deleted successfully.',
    'delete_error' => 'Cannot delete Account Group as it is associated with other records.',
    'has_children' => 'Cannot delete this account group. It has child groups assigned.',
    'restored' => 'Account Group restored successfully.',
    'has_accounts' => 'Cannot delete this account group. It has Accounts assigned in Account Master',
  ],
  'modal' => [
    'load_error' => 'Failed to load modal. Please try again.',
    'load_success' => 'Modal loaded successfully.',
  ],
  'company_selection' => [
    'no_company' => 'No companies found or you do not have access rights'
  ],
  'unit' => [
    'exists' => 'Unit already exists.',
    'not_found' => 'Unit not found.',
    'created' => 'Unit created successfully.',
    'updated' => 'Unit updated successfully.',
    'deleted' => 'Unit deleted successfully.',
    'restored' => 'Unit restored successfully.',

    'delete_error' => 'Cannot delete Unit as it is associated with other records.',
    'has_unit_conversion' => 'Cannot delete Unit as it is associated with Unit Conversion Master.',
  ],

  'unit_conversion' => [
    'exists' => 'Unit Conversion already exists.',
    'not_found' => 'Unit Conversion not found.',
    'created' => 'Unit Conversion created successfully.',
    'updated' => 'Unit Conversion updated successfully.',
    'deleted' => 'Unit Conversion deleted successfully.',
    'restored' => 'Unit Conversion restored successfully.',

    'delete_error' => 'Cannot delete Unit Conversion as it is associated with other records.',
    'has_accounts' => 'Cannot delete Unit Conversion as it is associated with Product Master.',
  ],

  'item' => [
    'exists' => 'Item already exists.',
    'not_found' => 'Item not found.',
    'created' => 'Item created successfully.',
    'updated' => 'Item updated successfully.',
    'deleted' => 'Item deleted successfully.',
    'restored' => 'Item restored successfully.',

    'delete_error' => 'Cannot delete Item as it is associated with other records.',
    'has_accounts' => 'Cannot delete Item as it is associated with Account Master.',
  ],

  'bill_sundry' => [
    'exists' => 'Bill Sundry already exists.',
    'not_found' => 'Bill Sundry not found.',
    'created' => 'Bill Sundry created successfully.',
    'updated' => 'Bill Sundry updated successfully.',
    'deleted' => 'Bill Sundry deleted successfully.',
    'restored' => 'Bill Sundry restored successfully.',

    'delete_error' => 'Cannot delete Bill Sundry as it is associated with other records.',
    'has_accounts' => 'Cannot delete Bill Sundry as it is associated with Account Master.',
  ],

  'sale_type' => [
    'exists' => 'sale type already exists.',
    'not_found' => 'sale type not found.',
    'created' => 'sale type created successfully.',
    'updated' => 'sale type updated successfully.',
    'deleted' => 'sale type deleted successfully.',
    'restored' => 'sale type restored successfully.',

    'delete_error' => 'Cannot delete sale type as it is associated with other records.',
    'has_accounts' => 'Cannot delete sale type as it is associated with Account Master.',
  ],
  'purchase_type' => [
    'exists' => 'Purchase Type already exists.',
    'not_found' => 'Purchase Type not found.',
    'created' => 'Purchase Type created successfully.',
    'updated' => 'Purchase Type updated successfully.',
    'deleted' => 'Purchase Type deleted successfully.',
    'restored' => 'Purchase Type restored successfully.',

    'delete_error' => 'Cannot delete Purchase Type as it is associated with other records.',
    'has_accounts' => 'Cannot delete Purchase Type as it is associated with Account Master.',
  ],

  'item_group' => [
    'exists' => 'Item Group already exists.',
    'not_found' => 'Item Group not found.',
    'created' => 'Item Group created successfully.',
    'updated' => 'Item Group updated successfully.',
    'deleted' => 'Item Group deleted successfully.',
    'restored' => 'Item Group restored successfully.',
    'delete_error' => 'Cannot delete Item Group as it is associated with other records.',
    'has_items' => 'Cannot delete Item Group as it is associated with Item Master.',
  ],

  'company' => [
    'exists' => 'Company already exists.',
    'not_found' => 'Company not found.',
    'created' => 'Company created successfully.',
    'updated' => 'Company updated successfully.',
    'deleted' => 'Company deleted successfully.',
    'restored' => 'Company restored successfully.',
    'delete_error' => 'Cannot delete Company as it is associated with other records.',
    'has_items' => 'Cannot delete Company as it is associated with Item Master.',
  ],

  'broker' => [
    'exists' => 'Broker already exists.',
    'not_found' => 'Broker not found.',
    'created' => 'Broker created successfully.',
    'updated' => 'Broker updated successfully.',
    'deleted' => 'Broker deleted successfully.',
    'restored' => 'Broker restored successfully.',
    'delete_error' => 'Cannot delete Broker as it is associated with other records.',
    'has_items' => 'Cannot delete Broker as it is associated with Item Master.',
  ],


  
  'condition' => [
    'exists' => 'Condition already exists.',
    'not_found' => 'Condition not found.',
    'created' => 'Condition created successfully.',
    'updated' => 'Condition updated successfully.',
    'deleted' => 'Condition deleted successfully.',
    'restored' => 'Condition restored successfully.',
    'delete_error' => 'Cannot delete Condition as it is associated with other records.',
    'has_condition_conversion' => 'Cannot delete Condition as it is associated with Condition Conversion Master.',
  ],

  'element' => [
    'exists' => 'Element already exists.',
    'not_found' => 'Element not found.',
    'created' => 'Element created successfully.',
    'updated' => 'Element updated successfully.',
    'deleted' => 'Element deleted successfully.',
    'restored' => 'Element restored successfully.',
    'delete_error' => 'Cannot delete Element as it is associated with other records.',
  ],

  'destination' => [
    'exists' => 'Destination already exists.',
    'not_found' => 'Destination not found.',
    'created' => 'Destination created successfully.',
    'updated' => 'Destination updated successfully.',
    'deleted' => 'Destination deleted successfully.',
    'restored' => 'Destination restored successfully.',

    'delete_error' => 'Cannot delete Destination as it is associated with other records.',
    'has_destination' => 'Cannot delete Destination as it is associated with godown Master.',
  ],


  
  'dairy_parameter' => [
    'exists' => 'Dairy Parameter already exists.',
    'not_found' => 'Dairy Parameter not found.',
    'created' => 'Dairy Parameter created successfully.',
    'updated' => 'Dairy Parameter updated successfully.',
    'deleted' => 'Dairy Parameter deleted successfully.',
    'restored' => 'Dairy Parameter restored successfully.',
    'delete_error' => 'Cannot delete Dairy Parameter as it is associated with other records.',
  ],

  'godown' => [
    'exists' => 'Godown already exists.',
    'not_found' => 'Godown not found.',
    'created' => 'Godown created successfully.',
    'updated' => 'Godown updated successfully.',
    'deleted' => 'Godown deleted successfully.',
    'restored' => 'Godown restored successfully.',
    'delete_error' => 'Cannot delete Godown as it is associated with other records.',    
  ],

  'role' => [
    'exists' => 'Role already exists.',
    'not_found' => 'Role not found.',
    'created' => 'Role created successfully.',
    'updated' => 'Role updated successfully.',
    'deleted' => 'Role deleted successfully.',
    'restored' => 'Role restored successfully.',
    'has_permissions' => 'This role cannot be deleted because it has permissions assigned to it. Please remove all permissions before attempting to delete this role.', 
  ],
  
  'purchase_order' => [
    'exists' => 'Purchase Order already exists.',
    'not_found' => 'Purchase Order not found.',
    'created' => 'Purchase Order created successfully.',
    'updated' => 'Purchase Order updated successfully.',
    'deleted' => 'Purchase Order deleted successfully.',
    'restored' => 'Purchase Order restored successfully.',
    'fetched' => 'Purchase Order data fetched successfully',

    'delete_error' => 'Cannot delete Purchase Order as it is associated with other records.',
    'has_transactions' => 'Cannot delete Purchase Order as it is associated with Purchase Invoice.',
    'throwable_error' => 'Failed to create purchase order. Please try again later',
  ],

  'payee_category' => [
    'exists' => 'Payee Category already exists.',
    'not_found' => 'Payee Category not found.',
    'created' => 'Payee Category created successfully.',
    'updated' => 'Payee Category updated successfully.',
    'deleted' => 'Payee Category deleted successfully.',
    'restored' => 'Payee Category restored successfully.',
  ],
  'user' => [
    'exists' => 'User already exists.',
    'not_found' => 'User not found.', 
    'created' => 'User created successfully.',
    'updated' => 'User updated successfully.',
    'deleted' => 'User deleted successfully.',
    'restored' => 'User restored successfully.',
    'delete_error' => 'Cannot delete User as it is associated with other records.',
     'has_user_conversion' => 'Cannot delete User as it is associated with User Conversion Master.',
  ],  


  'tds_category' => [
    'exists' => 'TDS Category already exists.',
    'not_found' => 'TDS Category not found.',
    'created' => 'TDS Category created successfully.',
    'updated' => 'TDS Category updated successfully.',
    'deleted' => 'TDS Category deleted successfully.',
    'restored' => 'TDS Category restored successfully.',
  ],
];
