'use client'

import { Header } from '@/components/header'
import { ProductCard } from '@/components/product-card'
import { Zap } from 'lucide-react'
import { useCart } from '@/lib/cart-context'
import { useQuery } from '@tanstack/react-query'
import api from '@/lib/axios'

interface ApiProduct {
  id: number
  name: string
  price: number
  original_price: number
  image: string
  current_stock: number
  expiry_at: string | null
}

interface Product {
  id: number
  name: string
  price: number
  originalPrice: number
  image: string
  discount: number
  timeLeft: string
  current_stock: number
}

function calcDiscount(price: number, originalPrice: number): number {
  if (!originalPrice || originalPrice <= price) return 0
  return Math.round(((originalPrice - price) / originalPrice) * 100)
}

function calcTimeLeft(expiryAt: string | null): string {
  if (!expiryAt) return 'Expired'

  const diff = new Date(expiryAt).getTime() - Date.now()
  if (diff <= 0) return 'Expired'

  const h = Math.floor(diff / 1000 / 60 / 60)
  const m = Math.floor((diff / 1000 / 60) % 60)

  if (h > 0) return `${h}h ${m}m`
  return `${m}m`
}

async function fetchProducts(): Promise<Product[]> {
  try {
    const { data } = await api.get('/products/list')
    console.log('API response:', data)
    console.log('products array:', data.products)

    const products: ApiProduct[] = data.products ?? data.data ?? data

    if (!Array.isArray(products)) {
      console.error('products is not array:', products)
      return []
    }

    return products.map((p) => ({
      id:            Number(p.id),
      name:          p.name,
      price:         Number(p.price),
      originalPrice: Number(p.original_price),
      image:         p.image_url,
      current_stock: Number(p.current_stock),
      discount:      calcDiscount(Number(p.price), Number(p.original_price)),
      timeLeft:      calcTimeLeft(p.expiry_at),
    }))
  } catch (err) {
    console.error('fetchProducts error:', err)
    throw err
  }
}

export default function Home() {
  const { addToCart } = useCart()

  const { data: products = [], isLoading, isError } = useQuery({
    queryKey:  ['products'],
    queryFn:   fetchProducts,
    refetchInterval: 60_000, // recalculate timeLeft every minute
  })

  const handleAddToCart = (productId: number, quantity: number) => {
    const product = products.find((p) => p.id === productId)
    if (!product) return

    addToCart(productId, quantity, {
      id:    productId,
      name:  product.name,
      price: product.price,
      image: product.image,
    })
  }

  return (
    <div className="min-h-screen bg-gradient-to-b from-gray-50 to-white">
      <Header />

      {/* Hero */}
      <section className="bg-gradient-to-r from-red-600 to-orange-500 text-white py-12">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
          <div className="flex items-center justify-center gap-2 mb-4">
            <Zap size={32} className="animate-pulse" />
            <h2 className="text-4xl sm:text-5xl font-bold">⚡ Today&apos;s Flash Sale</h2>
            <Zap size={32} className="animate-pulse" />
          </div>
          <p className="text-lg text-red-100 mb-6">
            Unbeatable deals on premium tech—available for a limited time only!
          </p>
          <div className="inline-block bg-white/20 backdrop-blur-sm px-6 py-3 rounded-full">
            <p className="text-white font-semibold">⏰ Next sale in: 5 days, 12 hours</p>
          </div>
        </div>
      </section>

      {/* Products */}
      <section className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div className="mb-8">
          <h3 className="text-3xl font-bold text-gray-900 mb-2">Today&apos;s Deals</h3>
          <p className="text-gray-600">Limited stock available. Shop now before they&apos;re gone!</p>
        </div>

        {isLoading && (
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            {[...Array(6)].map((_, i) => (
              <div key={i} className="bg-gray-200 animate-pulse rounded-xl h-80" />
            ))}
          </div>
        )}

        {isError && (
          <p className="text-center text-red-600 font-semibold">
            Failed to load products. Please try again.
          </p>
        )}

        {!isLoading && !isError && (
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            {products.map((product) => (
              <ProductCard key={product.id} {...product} onAddToCart={handleAddToCart} />
            ))}
          </div>
        )}
      </section>

      {/* Social Proof */}
      <section className="bg-gray-900 text-white py-16">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 sm:grid-cols-3 gap-8 text-center">
            <div><p className="text-4xl font-bold mb-2">50K+</p><p className="text-gray-400">Happy Customers</p></div>
            <div><p className="text-4xl font-bold mb-2">98%</p><p className="text-gray-400">Satisfaction Rate</p></div>
            <div><p className="text-4xl font-bold mb-2">24/7</p><p className="text-gray-400">Customer Support</p></div>
          </div>
        </div>
      </section>

      {/* Footer */}
      <footer className="bg-gray-100 border-t border-gray-200 py-8">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
            <div>
              <h4 className="font-bold text-gray-900 mb-4">About Us</h4>
              <ul className="space-y-2 text-gray-600 text-sm">
                <li><a href="#" className="hover:text-red-600">About FlashDeal</a></li>
                <li><a href="#" className="hover:text-red-600">Our Story</a></li>
                <li><a href="#" className="hover:text-red-600">Careers</a></li>
              </ul>
            </div>
            <div>
              <h4 className="font-bold text-gray-900 mb-4">Customer Service</h4>
              <ul className="space-y-2 text-gray-600 text-sm">
                <li><a href="#" className="hover:text-red-600">Contact Us</a></li>
                <li><a href="#" className="hover:text-red-600">Returns & Refunds</a></li>
                <li><a href="#" className="hover:text-red-600">Shipping Info</a></li>
              </ul>
            </div>
            <div>
              <h4 className="font-bold text-gray-900 mb-4">Policies</h4>
              <ul className="space-y-2 text-gray-600 text-sm">
                <li><a href="#" className="hover:text-red-600">Privacy Policy</a></li>
                <li><a href="#" className="hover:text-red-600">Terms of Service</a></li>
                <li><a href="#" className="hover:text-red-600">Cookie Policy</a></li>
              </ul>
            </div>
            <div>
              <h4 className="font-bold text-gray-900 mb-4">Follow Us</h4>
              <ul className="space-y-2 text-gray-600 text-sm">
                <li><a href="#" className="hover:text-red-600">Instagram</a></li>
                <li><a href="#" className="hover:text-red-600">Facebook</a></li>
                <li><a href="#" className="hover:text-red-600">Twitter</a></li>
              </ul>
            </div>
          </div>
          <div className="border-t border-gray-300 pt-8">
            <p className="text-center text-gray-600 text-sm">
              © 2024 FlashDeal. All rights reserved. Flash sales change daily!
            </p>
          </div>
        </div>
      </footer>
    </div>
  )
}