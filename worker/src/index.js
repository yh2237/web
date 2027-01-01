import page from './down.html';

export default {
  async fetch(request) {
    const response = await fetch(request).catch(() => new Response(null, { status: 502 }));
    if (!isDown(response.status) || !request.headers.get('Accept')?.includes('text/html')) {
      return response;
    }

    return new Response(page, {
      status: 503,
      headers: {
        'Content-Type': 'text/html; charset=UTF-8',
        'Cache-Control': 'no-store',
        'Retry-After': '300',
      },
    });
  },
};

function isDown(status) {
  return status === 502 || status === 504 || status >= 520;
}
