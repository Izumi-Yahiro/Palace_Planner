import React, { useState, useEffect } from 'react';
import { useParams, Link } from 'react-router-dom';

const MenuManagement = () => {
  const { palaceId } = useParams();
  const [palace, setPalace] = useState(null);
  const [palaces, setPalaces] = useState([]);
  const [menu, setMenu] = useState(null);
  const [menuItems, setMenuItems] = useState([]);
  const [loading, setLoading] = useState(true);
  const [showMenuForm, setShowMenuForm] = useState(false);
  const [showItemForm, setShowItemForm] = useState(false);
  const [editingItem, setEditingItem] = useState(null);
  const [error, setError] = useState('');
  const [success, setSuccess] = useState('');
  const [menuFormData, setMenuFormData] = useState({
    name: '',
    description: ''
  });
  const [itemFormData, setItemFormData] = useState({
    name: '',
    description: '',
    price: '',
    category: 'veg',
    is_available: true
  });

  useEffect(() => {
    if (palaceId) {
      fetchPalaceData();
    } else {
      fetchAllPalaces();
    }
  }, [palaceId]);

  const fetchAllPalaces = async () => {
    try {
      setLoading(true);
      const token = localStorage.getItem('token');
      
      const response = await fetch('/api/palaces', {
        headers: {
          'Authorization': `Bearer ${token}`,
          'Accept': 'application/json'
        }
      });

      if (response.ok) {
        const palacesData = await response.json();
        setPalaces(palacesData);
      } else {
        setError('Failed to load palaces');
      }
    } catch (error) {
      console.error('Error fetching palaces:', error);
      setError('Failed to load palaces');
    } finally {
      setLoading(false);
    }
  };

  const fetchPalaceData = async () => {
    try {
      setLoading(true);
      const token = localStorage.getItem('token');
      
      const [palaceResponse, menuResponse] = await Promise.all([
        fetch(`/api/palaces/${palaceId}`, {
          headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json'
          }
        }),
        fetch(`/api/menus?palace_id=${palaceId}`, {
          headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json'
          }
        })
      ]);

      if (palaceResponse.ok) {
        const palaceData = await palaceResponse.json();
        setPalace(palaceData);
      }

      if (menuResponse.ok) {
        const menuData = await menuResponse.json();
        if (menuData.length > 0) {
          setMenu(menuData[0]);
          setMenuItems(menuData[0].menu_items || []);
        }
      }
    } catch (error) {
      console.error('Error fetching palace data:', error);
      setError('Failed to load palace data');
    } finally {
      setLoading(false);
    }
  };

  const handleCreateMenu = async (e) => {
    e.preventDefault();
    try {
      setError('');
      setSuccess('');
      
      const token = localStorage.getItem('token');
      const response = await fetch('/api/menus', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Authorization': `Bearer ${token}`
        },
        body: JSON.stringify({
          ...menuFormData,
          palace_id: palaceId
        })
      });

      if (response.ok) {
        setSuccess('Menu created successfully!');
        setShowMenuForm(false);
        setMenuFormData({ name: '', description: '' });
        fetchPalaceData();
        setTimeout(() => setSuccess(''), 3000);
      } else {
        const errorData = await response.json();
        setError(errorData.message || 'Failed to create menu');
      }
    } catch (error) {
      console.error('Error creating menu:', error);
      setError('Failed to create menu');
    }
  };

  const handleCreateMenuItem = async (e) => {
    e.preventDefault();
    try {
      setError('');
      setSuccess('');
      
      const token = localStorage.getItem('token');
      const response = await fetch('/api/menu-items', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Authorization': `Bearer ${token}`
        },
        body: JSON.stringify({
          ...itemFormData,
          menu_id: menu.id
        })
      });

      if (response.ok) {
        setSuccess('Menu item created successfully!');
        setShowItemForm(false);
        resetItemForm();
        fetchPalaceData();
        setTimeout(() => setSuccess(''), 3000);
      } else {
        const errorData = await response.json();
        setError(errorData.message || 'Failed to create menu item');
      }
    } catch (error) {
      console.error('Error creating menu item:', error);
      setError('Failed to create menu item');
    }
  };

  const handleEditItem = (item) => {
    setEditingItem(item);
    setItemFormData({
      name: item.name,
      description: item.description,
      price: item.price,
      category: item.category,
      is_available: item.is_available
    });
    setShowItemForm(true);
  };

  const handleDeleteItem = async (id) => {
    if (!window.confirm('Are you sure you want to delete this menu item?')) {
      return;
    }

      try {
        setError('');
      setSuccess('');
      
        const token = localStorage.getItem('token');
        const response = await fetch(`/api/menu-items/${id}`, {
          method: 'DELETE',
          headers: {
            'Authorization': `Bearer ${token}`
          }
        });

        if (response.ok) {
          setSuccess('Menu item deleted successfully!');
          fetchPalaceData();
          setTimeout(() => setSuccess(''), 3000);
        } else {
          const errorData = await response.json();
          setError(errorData.message || 'Failed to delete menu item');
        }
      } catch (error) {
        console.error('Error deleting menu item:', error);
      setError('Failed to delete menu item');
    }
  };

  const resetItemForm = () => {
    setItemFormData({
      name: '',
      description: '',
      price: '',
      category: 'veg',
      is_available: true
    });
    setEditingItem(null);
  };

  const handleCancelItem = () => {
    setShowItemForm(false);
    resetItemForm();
  };

  if (loading) {
    return (
      <div className="flex items-center justify-center min-h-[calc(100vh-200px)]">
        <div className="text-center">
          <div className="animate-spin rounded-full h-16 w-16 border-4 border-blue-600 border-t-transparent mx-auto mb-4"></div>
          <p className="text-lg text-gray-600 font-medium">Loading menu data...</p>
        </div>
      </div>
    );
  }

  // If no palaceId is provided, show palace selection
  if (!palaceId) {
    return (
      <div className="space-y-6">
        {/* Header */}
        <div className="bg-gradient-to-br from-blue-600 via-purple-600 to-indigo-700 rounded-2xl p-6 text-white">
          <div className="flex items-center justify-between">
            <div>
              <h1 className="text-3xl font-bold">Menu Management</h1>
              <p className="text-blue-100 mt-2">Select a palace to manage its menus and catering options</p>
            </div>
            <div className="text-4xl">🍽️</div>
          </div>
        </div>

        {/* Error/Success Messages */}
        {error && (
          <div className="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl">
            {error}
          </div>
        )}
        {success && (
          <div className="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl">
            {success}
          </div>
        )}

        {/* Palaces Grid */}
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          {palaces.map((palace) => (
            <div key={palace.id} className="bg-white/90 backdrop-blur-sm rounded-2xl shadow-xl border border-gray-200/50 p-6 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
              <div className="flex items-center justify-between mb-4">
                <div className="w-12 h-12 bg-gradient-to-br from-blue-100 to-purple-100 rounded-xl flex items-center justify-center shadow-lg">
                  <svg className="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                  </svg>
                </div>
                <span className="text-sm text-gray-500">Palace</span>
              </div>
              
              <h3 className="text-xl font-bold text-gray-900 mb-2">{palace.name}</h3>
              <p className="text-gray-600 mb-4">{palace.location}</p>
              
              <div className="flex items-center justify-between">
                <div className="text-sm text-gray-500">
                  {palace.menus_count || 0} menus
                </div>
                <Link
                  to={`/admin/palaces/${palace.id}/menu`}
                  className="px-4 py-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-xl text-sm font-semibold hover:from-blue-700 hover:to-purple-700 transition-all duration-200"
                >
                  Manage Menus
          </Link>
              </div>
            </div>
          ))}
        </div>

        {palaces.length === 0 && (
          <div className="text-center py-12">
            <div className="text-6xl mb-4">🏰</div>
            <h3 className="text-xl font-bold text-gray-900 mb-2">No Palaces Found</h3>
            <p className="text-gray-600 mb-6">Create some palaces first to manage their menus</p>
            <Link
              to="/admin/palaces"
              className="px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-xl font-semibold hover:from-blue-700 hover:to-purple-700 transition-all duration-200"
            >
              Go to Palaces
            </Link>
          </div>
        )}
      </div>
    );
  }

  // If palaceId is provided, show the specific palace menu management
  return (
    <div className="space-y-6">
      {/* Header */}
      <div className="bg-gradient-to-br from-blue-600 via-purple-600 to-indigo-700 rounded-2xl p-6 text-white">
        <div className="flex items-center justify-between">
          <div>
            <h1 className="text-3xl font-bold">Menu Management</h1>
            <p className="text-blue-100 mt-2">
              {palace ? `${palace.name} - ${palace.location}` : 'Loading palace...'}
            </p>
          </div>
          <div className="text-4xl">🍽️</div>
        </div>
      </div>

      {/* Error/Success Messages */}
      {error && (
        <div className="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl">
          {error}
        </div>
      )}
      {success && (
        <div className="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl">
          {success}
        </div>
      )}

      {/* Back to Palaces */}
      <div className="flex justify-between items-center">
        <Link
          to="/admin/menus"
          className="flex items-center text-blue-600 hover:text-blue-700 font-medium"
        >
          <svg className="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 19l-7-7 7-7" />
          </svg>
          Back to All Palaces
        </Link>
      </div>

      {/* Menu Section */}
      {!menu ? (
        <div className="bg-white/90 backdrop-blur-sm rounded-2xl shadow-xl border border-gray-200/50 p-8 text-center">
          <div className="text-6xl mb-4">🍽️</div>
          <h3 className="text-xl font-bold text-gray-900 mb-2">No Menu Found</h3>
          <p className="text-gray-600 mb-6">This palace doesn't have a menu yet. Create one to get started!</p>
          <button
            onClick={() => setShowMenuForm(true)}
            className="px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-xl font-semibold hover:from-blue-700 hover:to-purple-700 transition-all duration-200"
          >
            Create Menu
          </button>
        </div>
      ) : (
        <div className="space-y-6">
          {/* Menu Info */}
          <div className="bg-white/90 backdrop-blur-sm rounded-2xl shadow-xl border border-gray-200/50 p-6">
            <div className="flex items-center justify-between mb-4">
              <div>
                <h2 className="text-2xl font-bold text-gray-900">{menu.name}</h2>
                <p className="text-gray-600">{menu.description}</p>
              </div>
              <button
                onClick={() => setShowItemForm(true)}
                className="px-4 py-2 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-xl text-sm font-semibold hover:from-green-700 hover:to-emerald-700 transition-all duration-200"
              >
                Add Menu Item
              </button>
            </div>
        </div>

          {/* Menu Items */}
          <div className="bg-white/90 backdrop-blur-sm rounded-2xl shadow-xl border border-gray-200/50 overflow-hidden">
            <div className="px-6 py-4 border-b border-gray-200/50 bg-gradient-to-r from-gray-50 to-blue-50">
              <h3 className="text-xl font-bold text-gray-900">Menu Items</h3>
          </div>
          <div className="overflow-x-auto">
            <table className="min-w-full divide-y divide-gray-200/50">
              <thead className="bg-gradient-to-r from-gray-50 to-gray-100">
                <tr>
                  <th className="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                    Item Name
                  </th>
                  <th className="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                    Description
                  </th>
                  <th className="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                    Price
                  </th>
                  <th className="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                    Category
                  </th>
                  <th className="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                    Status
                  </th>
                  <th className="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                    Actions
                  </th>
                </tr>
              </thead>
                <tbody className="bg-white divide-y divide-gray-200/50">
                  {menuItems.map((item) => (
                    <tr key={item.id} className="hover:bg-gray-50">
                      <td className="px-6 py-4 whitespace-nowrap">
                        <div className="text-sm font-medium text-gray-900">{item.name}</div>
                      </td>
                      <td className="px-6 py-4">
                        <div className="text-sm text-gray-600">{item.description}</div>
                      </td>
                      <td className="px-6 py-4 whitespace-nowrap">
                        <div className="text-sm font-medium text-gray-900">${item.price}</div>
                      </td>
                      <td className="px-6 py-4 whitespace-nowrap">
                        <span className={`inline-flex px-2 py-1 text-xs font-semibold rounded-full ${
                          item.category === 'veg' 
                            ? 'bg-green-100 text-green-800' 
                            : 'bg-red-100 text-red-800'
                        }`}>
                          {item.category === 'veg' ? 'Vegetarian' : 'Non-Vegetarian'}
                        </span>
                      </td>
                      <td className="px-6 py-4 whitespace-nowrap">
                        <span className={`inline-flex px-2 py-1 text-xs font-semibold rounded-full ${
                          item.is_available 
                            ? 'bg-green-100 text-green-800' 
                            : 'bg-red-100 text-red-800'
                        }`}>
                          {item.is_available ? 'Available' : 'Unavailable'}
                          </span>
                      </td>
                      <td className="px-6 py-4 whitespace-nowrap text-sm font-medium">
                          <button
                            onClick={() => handleEditItem(item)}
                          className="text-blue-600 hover:text-blue-900 mr-3"
                          >
                            Edit
                          </button>
                          <button
                            onClick={() => handleDeleteItem(item.id)}
                          className="text-red-600 hover:text-red-900"
                          >
                            Delete
                          </button>
                      </td>
                    </tr>
                  ))}
              </tbody>
            </table>
              {menuItems.length === 0 && (
                <div className="text-center py-8">
                  <div className="text-4xl mb-2">🍽️</div>
                  <p className="text-gray-500">No menu items yet. Add some items to get started!</p>
                </div>
              )}
            </div>
          </div>
        </div>
      )}

      {/* Create Menu Form */}
      {showMenuForm && (
        <div className="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50">
          <div className="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-md mx-4">
            <h3 className="text-xl font-bold text-gray-900 mb-4">Create New Menu</h3>
            <form onSubmit={handleCreateMenu}>
              <div className="space-y-4">
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-2">
                    Menu Name
                  </label>
                  <input
                    type="text"
                    value={menuFormData.name}
                    onChange={(e) => setMenuFormData({...menuFormData, name: e.target.value})}
                    className="w-full px-3 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    required
                  />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-2">
                    Description
                  </label>
                  <textarea
                    value={menuFormData.description}
                    onChange={(e) => setMenuFormData({...menuFormData, description: e.target.value})}
                    className="w-full px-3 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    rows="3"
                    required
                  />
                </div>
              </div>
              <div className="flex justify-end space-x-3 mt-6">
                <button
                  type="button"
                  onClick={() => setShowMenuForm(false)}
                  className="px-4 py-2 text-gray-700 bg-gray-100 rounded-xl hover:bg-gray-200 transition-colors duration-200"
                >
                  Cancel
                </button>
                <button
                  type="submit"
                  className="px-4 py-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-xl font-semibold hover:from-blue-700 hover:to-purple-700 transition-all duration-200"
                >
                  Create Menu
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* Create/Edit Menu Item Form */}
      {showItemForm && (
        <div className="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50">
          <div className="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-md mx-4">
            <h3 className="text-xl font-bold text-gray-900 mb-4">
              {editingItem ? 'Edit Menu Item' : 'Add New Menu Item'}
            </h3>
            <form onSubmit={handleCreateMenuItem}>
              <div className="space-y-4">
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-2">
                    Item Name
                  </label>
                  <input
                    type="text"
                    value={itemFormData.name}
                    onChange={(e) => setItemFormData({...itemFormData, name: e.target.value})}
                    className="w-full px-3 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    required
                  />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-2">
                    Description
                  </label>
                  <textarea
                    value={itemFormData.description}
                    onChange={(e) => setItemFormData({...itemFormData, description: e.target.value})}
                    className="w-full px-3 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    rows="3"
                    required
                  />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-2">
                    Price
                  </label>
                  <input
                    type="number"
                    step="0.01"
                    value={itemFormData.price}
                    onChange={(e) => setItemFormData({...itemFormData, price: e.target.value})}
                    className="w-full px-3 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    required
                  />
                </div>
                <div>
                  <label className="block text-sm font-medium text-gray-700 mb-2">
                    Category
                  </label>
                  <select
                    value={itemFormData.category}
                    onChange={(e) => setItemFormData({...itemFormData, category: e.target.value})}
                    className="w-full px-3 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  >
                    <option value="veg">Vegetarian</option>
                    <option value="non-veg">Non-Vegetarian</option>
                  </select>
                </div>
                <div className="flex items-center">
                  <input
                    type="checkbox"
                    id="is_available"
                    checked={itemFormData.is_available}
                    onChange={(e) => setItemFormData({...itemFormData, is_available: e.target.checked})}
                    className="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                  />
                  <label htmlFor="is_available" className="ml-2 block text-sm text-gray-700">
                    Available
                  </label>
                </div>
              </div>
              <div className="flex justify-end space-x-3 mt-6">
                <button
                  type="button"
                  onClick={handleCancelItem}
                  className="px-4 py-2 text-gray-700 bg-gray-100 rounded-xl hover:bg-gray-200 transition-colors duration-200"
                >
                  Cancel
                </button>
                <button
                  type="submit"
                  className="px-4 py-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-xl font-semibold hover:from-blue-700 hover:to-purple-700 transition-all duration-200"
                >
                  {editingItem ? 'Update Item' : 'Add Item'}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
};

export default MenuManagement; 