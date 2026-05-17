# CORS Configuration for Auction House API

## Overview
This Laravel backend has been configured to allow Cross-Origin Resource Sharing (CORS) requests from your Vue.js frontend.

## Configuration Files Updated

### 1. `/config/cors.php`
- **Created**: New CORS configuration file
- **Allowed Origins**: 
  - `http://localhost:3000` (React default)
  - `http://localhost:5173` (Vite default)
  - `http://localhost:8080` (Vue CLI default)
  - `127.0.0.1` variants of above
- **Allowed Methods**: All methods (`*`)
- **Allowed Headers**: All headers (`*`)
- **Supports Credentials**: `true` (for authentication)

### 2. `/config/sanctum.php`
- **Updated**: Added frontend ports to stateful domains
- **Added Ports**: 3000, 5173, 8080 for both localhost and 127.0.0.1

### 3. `/app/Http/Kernel.php`
- **Updated**: Enabled `EnsureFrontendRequestsAreStateful` middleware for API routes
- **CORS Middleware**: Already enabled in global middleware stack

### 4. `/routes/api.php`
- **Added**: CORS test route at `GET /api/cors-test`

## Testing CORS

### 1. Test Route
Visit: `http://localhost:8000/api/cors-test`

Expected response:
```json
{
  "success": true,
  "message": "CORS is working!",
  "timestamp": "2024-01-01T12:00:00.000000Z",
  "origin": "http://localhost:5173"
}
```

### 2. Frontend Test
From your Vue.js frontend, you can test with:

```javascript
// Test CORS
fetch('http://localhost:8000/api/cors-test')
  .then(response => response.json())
  .then(data => console.log('CORS Test:', data))
  .catch(error => console.error('CORS Error:', error));
```

## Environment Variables

Make sure your `.env` file includes:

```env
APP_URL=http://localhost:8000
SANCTUM_STATEFUL_DOMAINS=localhost,localhost:3000,localhost:5173,localhost:8080,127.0.0.1,127.0.0.1:3000,127.0.0.1:5173,127.0.0.1:8080,127.0.0.1:8000,::1
```

## Common Issues & Solutions

### 1. CORS Error Still Appearing
- Clear config cache: `php artisan config:cache`
- Restart your Laravel server
- Check that your frontend URL matches the allowed origins

### 2. Authentication Issues
- Ensure `EnsureFrontendRequestsAreStateful` is enabled in API middleware
- Check that your frontend is sending credentials with requests
- Verify Sanctum stateful domains include your frontend URL

### 3. Preflight Requests Failing
- The configuration allows all methods and headers
- Check browser developer tools Network tab for OPTIONS requests

## Production Considerations

For production, update the CORS configuration to:
- Specify exact frontend domains instead of using `*`
- Remove test routes
- Use HTTPS URLs
- Consider more restrictive allowed methods and headers

## Next Steps

1. Start your Laravel server: `php artisan serve`
2. Start your Vue.js frontend: `npm run dev`
3. Test the CORS test route
4. Test authentication endpoints from your frontend
