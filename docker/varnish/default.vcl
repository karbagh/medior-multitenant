vcl 4.1;

# Define backend
backend default {
    .host = "nginx";
    .port = "80";
    .connect_timeout = 1s;
    .first_byte_timeout = 30s;
    .between_bytes_timeout = 10s;
}

# Import standard VCL module for common utilities
import std;

sub vcl_recv {
    # Normalize request method: only cache GET and HEAD
    if (req.method != "GET" && req.method != "HEAD") {
        return (pass);
    }

    # Normalize host header to prevent cache duplication
    if (req.http.Host) {
        set req.http.Host = std.tolower(req.http.Host);
    }

    # Strip query parameters for static assets to improve cache hit rate
    if (req.url ~ "\.(css|js|jpg|jpeg|png|gif|svg|woff|woff2|ttf|eot|ico)(\?.*)?$") {
        set req.url = regsub(req.url, "\?.*$", "");
    }

    # Bypass cache for specific routes (e.g., Laravel API, admin, etc.)
    if (req.url ~ "^/(v1|register|user|admin|livewire/message)/") {
        return (pass);
    }

    # Bypass cache for requests with Authorization header or specific cookies
    if (req.http.Authorization || req.http.Cookie ~ "(session|laravel_|_token)") {
        return (pass);
    }

    # Remove cookies for static assets to maximize caching
    if (req.url ~ "\.(css|js|jpg|jpeg|png|gif|svg|woff|woff2|ttf|eot|ico)$") {
        unset req.http.Cookie;
    }

    # Normalize Accept-Encoding to reduce cache variations
    if (req.http.Accept-Encoding) {
        if (req.http.Accept-Encoding ~ "gzip") {
            set req.http.Accept-Encoding = "gzip";
        } elsif (req.http.Accept-Encoding ~ "deflate") {
            set req.http.Accept-Encoding = "deflate";
        } else {
            unset req.http.Accept-Encoding;
        }
    }

    return (hash);
}

sub vcl_backend_response {
    # Prevent caching if backend response includes Set-Cookie
    if (beresp.http.Set-Cookie) {
        set beresp.uncacheable = true;
        set beresp.ttl = 0s;
        return (deliver);
    }

    # Set cache TTL based on content type
    if (beresp.http.Content-Type ~ "text/html") {
        set beresp.ttl = 60s;
    } elseif (beresp.http.Content-Type ~ "(image|css|javascript|font)") {
        set beresp.ttl = 24h;
    } else {
        set beresp.ttl = 1h;
    }

    # Enable cache for 304 responses
    if (beresp.status == 304) {
        set beresp.uncacheable = false;
        set beresp.ttl = 1h;
    }

    # Remove unnecessary headers to reduce response size
    unset beresp.http.Server;
    unset beresp.http.X-Powered-By;

    # Enable compression if supported by client
    if (beresp.http.Content-Type ~ "(text|javascript|json|xml)") {
        set beresp.do_gzip = true;
    }

    return (deliver);
}

sub vcl_deliver {
    # Add cache hit/miss header
    if (obj.hits > 0) {
        set resp.http.X-Cache = "HIT";
    } else {
        set resp.http.X-Cache = "MISS";
    }

    # Add Varnish cache hit count for debugging
    set resp.http.X-Cache-Hits = obj.hits;

    # Remove internal Varnish headers
    unset resp.http.Via;
    unset resp.http.X-Varnish;

    return (deliver);
}

sub vcl_hash {
    # Include Host and URL in cache hash
    hash_data(req.url);
    if (req.http.Host) {
        hash_data(req.http.Host);
    } else {
        hash_data(server.ip);
    }

    # Include Accept-Encoding for compressed content
    if (req.http.Accept-Encoding) {
        hash_data(req.http.Accept-Encoding);
    }

    return (lookup);
}
