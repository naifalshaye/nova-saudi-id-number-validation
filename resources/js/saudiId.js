/**
 * Saudi national ID (starts with 1) / Iqama (starts with 2) number:
 * exactly 10 digits whose Luhn checksum is valid.
 * Mirrors Naif\SaudiIdNumber\Rules\ValidSaudiIdNumber (which is enforced on the server).
 *
 * @returns {boolean}
 */
export function isValidSaudiId(value) {
  if (typeof value !== 'string' && typeof value !== 'number') {
    return false
  }

  const id = String(value).trim()

  if (!/^[12][0-9]{9}$/.test(id)) {
    return false
  }

  let sum = 0

  for (let i = 0; i < 10; i++) {
    const digit = id.charCodeAt(i) - 48

    if (i % 2 === 0) {
      const doubled = digit * 2
      sum += Math.floor(doubled / 10) + (doubled % 10)
    } else {
      sum += digit
    }
  }

  return sum % 10 === 0
}
