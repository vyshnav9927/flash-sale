'use client'

import { useState, useEffect } from 'react'
import { ShoppingCart, Heart, Check } from 'lucide-react'

interface ProductCardProps {
  id: number
  name: string
  price: number
  originalPrice: number
  image: string
  discount: number
  timeLeft: string
  onAddToCart: (id: number, quantity: number) => void
}

export function ProductCard({
  id,
  name,
  price,
  originalPrice,
  image,
  discount,
  timeLeft,
  onAddToCart,
}: ProductCardProps) {
  const [quantity, setQuantity] = useState(1)
  const [isFavorite, setIsFavorite] = useState(false)
  const [isAdded, setIsAdded] = useState(false)

  useEffect(() => {
    if (isAdded) {
      const timer = setTimeout(() => setIsAdded(false), 1500)
      return () => clearTimeout(timer)
    }
  }, [isAdded])

  const handleAddToCart = () => {
    onAddToCart(id, quantity)
    setQuantity(1)
    setIsAdded(true)
  }

  return (
    <div className="bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-xl transition-shadow duration-300 group">
      {/* Image Container */}
      <div className="relative overflow-hidden bg-gray-100 h-64">
        <img
          src={image}
          alt={name}
          className="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"
        />

        {/* Flash Sale Badge */}
        <div className="absolute top-3 right-3 bg-red-600 text-white px-3 py-1 rounded-full text-xs font-bold flex items-center gap-1">
          <span>🔥</span> {discount}% OFF
        </div>

        {/* Timer */}
        <div className="absolute bottom-3 left-3 bg-black/80 text-white px-2 py-1 rounded text-xs font-semibold">
          ⏱️ {timeLeft}
        </div>

        {/* Favorite Button */}
        <button
          onClick={() => setIsFavorite(!isFavorite)}
          className="absolute top-3 left-3 bg-white rounded-full p-2 hover:bg-gray-100 transition-colors"
        >
          <Heart size={18} className={isFavorite ? 'fill-red-600 text-red-600' : 'text-gray-600'} />
        </button>
      </div>

      {/* Content */}
      <div className="p-4">
        <h3 className="font-semibold text-gray-900 mb-2 line-clamp-2 text-sm">{name}</h3>

        {/* Price Section */}
        <div className="mb-4">
          <div className="flex items-baseline gap-2 mb-1">
            <span className="text-2xl font-bold text-red-600">${price.toFixed(2)}</span>
            <span className="text-sm text-gray-500 line-through">${originalPrice.toFixed(2)}</span>
          </div>
          <div className="text-xs text-green-600 font-semibold">Save ${(originalPrice - price).toFixed(2)}</div>
        </div>

        {/* Quantity Selector */}
        <div className="flex items-center gap-2 mb-4">
          <button
            onClick={() => setQuantity(Math.max(1, quantity - 1))}
            className="px-2 py-1 border border-gray-300 rounded text-gray-700 hover:bg-gray-100 transition-colors text-sm"
          >
            −
          </button>
          <input
            type="number"
            min="1"
            value={quantity}
            onChange={(e) => setQuantity(Math.max(1, parseInt(e.target.value) || 1))}
            className="w-12 text-center border border-gray-300 rounded px-2 py-1 text-sm"
          />
          <button
            onClick={() => setQuantity(quantity + 1)}
            className="px-2 py-1 border border-gray-300 rounded text-gray-700 hover:bg-gray-100 transition-colors text-sm"
          >
            +
          </button>
        </div>

        {/* Add to Cart Button */}
        <button
          onClick={handleAddToCart}
          className={`w-full font-semibold py-2 rounded-lg transition-all duration-200 flex items-center justify-center gap-2 group ${
            isAdded
              ? 'bg-green-600 hover:bg-green-700 text-white'
              : 'bg-gradient-to-r from-red-600 to-orange-500 hover:from-red-700 hover:to-orange-600 text-white'
          }`}
        >
          {isAdded ? (
            <>
              <Check size={18} />
              <span>Added</span>
            </>
          ) : (
            <>
              <ShoppingCart size={18} />
              <span>Add to Cart</span>
            </>
          )}
        </button>
      </div>
    </div>
  )
}
