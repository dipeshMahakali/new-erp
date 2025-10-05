class AppStore {
  constructor() {
    this.gstData = {};
    this.accountData = {};
    this.items = {}; // key = rowId, value = itemData
  }

  // GST
  setGST(gstData) {
    this.gstData = gstData;
  }
  getGST() {
    return this.gstData;
  }

  // Item
  setItem(rowId, itemData) {
    this.items[rowId] = itemData;
  }
  getItem(rowId) {
    return this.items[rowId] || null;
  }
  deleteItem(rowId) {
    delete this.items[rowId];
  }
  getAllItems() {
    return Object.values(this.items);
  }

  // Account
  setAccount(accountData) {
    this.accountData = accountData;
  }
  getAccount() {
    return this.accountData;
  }
}

export default new AppStore();
