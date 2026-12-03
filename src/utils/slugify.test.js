import { describe, it, expect } from 'vitest'
import { slugify } from './slugify.js'

describe('slugify', () => {
  it('converts a simple string to lowercase with hyphens', () => {
    expect(slugify('Hello World')).toBe('hello-world')
  })

  it('handles multiple spaces', () => {
    expect(slugify('Hello   World')).toBe('hello-world')
  })

  it('removes special characters', () => {
    expect(slugify('Hello@World!')).toBe('hello-world')
  })

  it('handles empty string', () => {
    expect(slugify('')).toBe('')
  })

  it('handles string with only special characters', () => {
    expect(slugify('@#$%')).toBe('')
  })

  it('converts uppercase to lowercase', () => {
    expect(slugify('HELLO WORLD')).toBe('hello-world')
  })

  it('handles numbers', () => {
    expect(slugify('Version 2.0')).toBe('version-2-0')
  })

  it('trims leading and trailing spaces', () => {
    expect(slugify('  Hello World  ')).toBe('hello-world')
  })

  it('handles unicode characters', () => {
    expect(slugify('Café München')).toBe('cafe-munchen')
  })

  it('does not produce double hyphens', () => {
    expect(slugify('Hello--World')).toBe('hello-world')
  })
})