import type { Metadata } from "next"

export const metadata: Metadata = {
  title: "СЗТК — Официальные поставки Sidel, Tetra Pak, GEA | Промышленный инжиниринг и AI",
  description:
    "ООО СЗТК — комплексный инжиниринг, поставка запчастей Sidel, Tetra Pak, GEA и внедрение Искусственного Интеллекта в производство.",
}

export default function RootLayout({
  children,
}: {
  children: React.ReactNode
}) {
  return (
    <html lang="ru">
      <body>{children}</body>
    </html>
  )
}
