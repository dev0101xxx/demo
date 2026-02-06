/** @type {import('next').NextConfig} */
const nextConfig = {
  async rewrites() {
    return [
      {
        source: "/",
        destination: "/site/index.html",
      },
      {
        source: "/about",
        destination: "/site/about/index.html",
      },
      {
        source: "/services/:path*",
        destination: "/site/services/:path*/index.html",
      },
      {
        source: "/brands/:path*",
        destination: "/site/brands/:path*/index.html",
      },
    ]
  },
}

export default nextConfig;
