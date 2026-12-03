/**
 * Converts a string to a URL-friendly slug.
 * @param {string} str - The string to slugify
 * @returns {string} - The slugified string
 */
export function slugify(str) {
  if (!str || typeof str !== 'string') {
    return ''
  }

  return str
    .normalize('NFD') // Decompose unicode characters (e.g., é -> e + ´)
    .replace(/[\u0300-\u036f]/g, '') // Remove diacritical marks
    .toLowerCase()
    .trim()
    // Replace special characters and spaces with hyphens
    .replace(/[^a-z0-9]+/g, '-')
    // Remove leading/trailing hyphens
    .replace(/^-+|-+$/g, '')
}