const API_URL = (import.meta.env.VITE_API_URL ?? '/api').replace(/\/+$/, '')

async function request(path, options = {}) {
  const response = await fetch(`${API_URL}${path}`, {
    ...options,
    headers: {
      Accept: 'application/json',
      ...(options.body ? { 'Content-Type': 'application/json' } : {}),
      ...options.headers,
    },
  })

  if (!response.ok) {
    throw new Error(`La API respondió con el estado ${response.status}`)
  }

  return response.json()
}

/**
 * @returns {Promise<Array<{id: number, codigo: string, tipo: string, cliente: string, estado: string, fecha_entrega: string|null}>>}
 */
export function getEquipos() {
  return request('/equipos')
}

/**
 * @param {string[]} codigos
 * @returns {Promise<{encontrados: string[], no_encontrados: string[]}>}
 */
export function validarEquipos(codigos) {
  return request('/validar-equipos', {
    method: 'POST',
    body: JSON.stringify({ codigos }),
  })
}
