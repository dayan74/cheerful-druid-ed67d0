import { getStore } from '@netlify/blobs'
import type { Config } from '@netlify/functions'

const STORE_NAME = 'admin-auth'
const CONFIG_KEY = 'config'

const DEFAULT_PASSWORDS = ['agency2026', 'admin123', 'admin@2026', 'recrute2026']

const RECOVERY_KEYS = [
  'recrute-master-2026',
  'recrute-reset-2026',
  'agency2026',
  'admin123',
  'admin@recruitingagency.com',
  'careers@recruitingagency.com',
  'admin@agency.com',
]

// Carries over the password set through the old per-browser reset flow, so admins who already
// reset their password are not locked out now that the check moved server-side.
const LEGACY_CUSTOM_PASSWORD = 'chennai@54321'

interface AuthConfig {
  customPassword: string | null
  updatedAt: string | null
}

async function getAuthConfig(): Promise<AuthConfig> {
  const store = getStore(STORE_NAME)
  const existing = await store.get(CONFIG_KEY, { type: 'json' })
  if (existing) return existing as AuthConfig
  return { customPassword: LEGACY_CUSTOM_PASSWORD, updatedAt: null }
}

export default async (req: Request) => {
  const url = new URL(req.url)

  if (req.method === 'GET') {
    const action = url.searchParams.get('action') || 'get_status'
    if (action === 'get_status') {
      const authConfig = await getAuthConfig()
      return Response.json({
        status: 'success',
        hasCustomPassword: Boolean(authConfig.customPassword),
        lastUpdated: authConfig.updatedAt,
      })
    }
    return Response.json({ status: 'error', message: 'Invalid GET action.' })
  }

  if (req.method !== 'POST') {
    return new Response('Method Not Allowed', { status: 405 })
  }

  let data: Record<string, string>
  try {
    data = await req.json()
  } catch {
    return Response.json({ status: 'error', message: 'Invalid request body.' })
  }

  const action = data.action

  if (action === 'login') {
    const user = (data.username || '').trim()
    const pass = (data.password || '').trim()

    if (!user || !pass) {
      return Response.json({ status: 'error', message: 'Please provide both username and password.' })
    }

    if (user.toLowerCase() !== 'admin') {
      return Response.json({ status: 'error', message: 'Invalid administrative username.' })
    }

    const authConfig = await getAuthConfig()
    const validPasswords = [...DEFAULT_PASSWORDS]
    if (authConfig.customPassword) validPasswords.push(authConfig.customPassword)

    if (validPasswords.includes(pass)) {
      return Response.json({ status: 'success', authenticated: true, message: 'Authentication successful.' })
    }

    return Response.json({
      status: 'error',
      authenticated: false,
      message: 'Invalid password. Please enter the correct password or use "Forgot Password?".',
    })
  }

  if (action === 'reset') {
    const recoveryKey = (data.recoveryKey || '').trim()
    const newPassword = (data.newPassword || '').trim()

    if (!recoveryKey) {
      return Response.json({ status: 'error', message: 'Master Security Key or Admin Email is required.' })
    }

    const isValidKey = RECOVERY_KEYS.some((key) => key.toLowerCase() === recoveryKey.toLowerCase())
    if (!isValidKey) {
      return Response.json({
        status: 'error',
        message: 'Invalid Master Security Key or Admin Email. Please check and try again.',
      })
    }

    if (newPassword.length < 4) {
      return Response.json({ status: 'error', message: 'Password must be at least 4 characters long.' })
    }

    const store = getStore(STORE_NAME)
    await store.setJSON(CONFIG_KEY, {
      customPassword: newPassword,
      updatedAt: new Date().toISOString(),
    })

    return Response.json({
      status: 'success',
      message: 'Password updated successfully across all browsers and devices!',
    })
  }

  return Response.json({ status: 'error', message: 'Unknown action requested.' })
}

export const config: Config = {
  path: '/api/admin-auth',
}
