export function capitalize(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
}

export function addEllipsis(text, limit = 15) {
  if (typeof text !== "string") return "";
  if (text.length <= limit) return text;
  return text.substring(0, limit) + "...";
}