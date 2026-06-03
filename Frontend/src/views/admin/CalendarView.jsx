import React, { useState, useEffect } from 'react';

const CalendarView = () => {
  const [palaces, setPalaces] = useState([]);
  const [selectedPalace, setSelectedPalace] = useState(null);
  const [calendarData, setCalendarData] = useState(null);
  const [loading, setLoading] = useState(false);
  const [view, setView] = useState('month');
  const [currentDate, setCurrentDate] = useState(new Date());

  useEffect(() => {
    fetchPalaces();
  }, []);

  useEffect(() => {
    if (selectedPalace) {
      fetchCalendarData();
    }
  }, [selectedPalace, currentDate, view]);

  const fetchPalaces = async () => {
    try {
      const response = await fetch('/api/palaces');
      const data = await response.json();
      setPalaces(data);
      if (data.length > 0) {
        setSelectedPalace(data[0]);
      }
    } catch (error) {
      console.error('Error fetching palaces:', error);
    }
  };

  const fetchCalendarData = async () => {
    if (!selectedPalace) return;

    setLoading(true);
    try {
      const startDate = getStartDate();
      const endDate = getEndDate();
      
      const response = await fetch(
        `/api/palaces/${selectedPalace.id}/calendar?start_date=${startDate}&end_date=${endDate}&view=${view}`,
        {
          headers: {
            'Authorization': `Bearer ${localStorage.getItem('token')}`
          }
        }
      );
      const data = await response.json();
      setCalendarData(data);
    } catch (error) {
      console.error('Error fetching calendar data:', error);
    } finally {
      setLoading(false);
    }
  };

  const getStartDate = () => {
    const date = new Date(currentDate);
    if (view === 'month') {
      date.setDate(1);
    } else if (view === 'week') {
      const day = date.getDay();
      date.setDate(date.getDate() - day);
    }
    return date.toISOString().split('T')[0];
  };

  const getEndDate = () => {
    const date = new Date(currentDate);
    if (view === 'month') {
      date.setMonth(date.getMonth() + 1, 0);
    } else if (view === 'week') {
      date.setDate(date.getDate() + 6);
    }
    return date.toISOString().split('T')[0];
  };

  const getStatusColor = (status) => {
    switch (status) {
      case 'confirmed': return 'bg-emerald-500';
      case 'pending': return 'bg-amber-500';
      case 'cancelled': return 'bg-red-500';
      default: return 'bg-gray-500';
    }
  };

  const renderMonthView = () => {
    if (!calendarData) return null;

    const days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    
    return (
      <div className="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl border border-gray-200/50 p-6">
        <div className="grid grid-cols-7 gap-1">
          {days.map(day => (
            <div key={day} className="p-2 text-center text-sm font-semibold text-gray-600">
              {day}
            </div>
          ))}
          
          {calendarData.calendar.map((day, index) => (
            <div
              key={index}
              className={`p-2 min-h-[80px] border border-gray-200/50 rounded-lg ${
                day.is_available ? 'bg-emerald-50/80' : 'bg-red-50/80'
              }`}
            >
              <div className="text-sm font-semibold text-gray-900">
                {new Date(day.date).getDate()}
              </div>
              <div className="text-xs text-gray-500 mt-1">
                {day.total_bookings} booking{day.total_bookings !== 1 ? 's' : ''}
              </div>
              {day.bookings.length > 0 && (
                <div className="mt-1">
                  {day.bookings.slice(0, 2).map((booking, idx) => (
                    <div
                      key={idx}
                      className={`text-xs p-1 rounded mb-1 text-white ${getStatusColor(booking.status)}`}
                    >
                      {booking.start_time}-{booking.end_time}
                    </div>
                  ))}
                  {day.bookings.length > 2 && (
                    <div className="text-xs text-gray-500">
                      +{day.bookings.length - 2} more
                    </div>
                  )}
                </div>
              )}
            </div>
          ))}
        </div>
      </div>
    );
  };

  const renderWeekView = () => {
    if (!calendarData) return null;

    const timeSlots = calendarData.time_slots || [];
    
    return (
      <div className="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl border border-gray-200/50 p-6 overflow-x-auto">
        <div className="min-w-[800px]">
          <div className="grid grid-cols-8 gap-1">
            <div className="p-2 text-sm font-semibold text-gray-600">Time</div>
            {calendarData.calendar.map((day, index) => (
              <div key={index} className="p-2 text-center text-sm font-semibold text-gray-600">
                {new Date(day.date).toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' })}
              </div>
            ))}
            
            {timeSlots.map((time, timeIndex) => (
              <React.Fragment key={timeIndex}>
                <div className="p-2 text-sm text-gray-600 border-t border-gray-200/50">
                  {time}
                </div>
                {calendarData.calendar.map((day, dayIndex) => {
                  const timeSlot = day.time_slots?.find(slot => slot.time === time);
                  return (
                    <div
                      key={`${dayIndex}-${timeIndex}`}
                      className={`p-2 text-xs border-t border-gray-200/50 ${
                        timeSlot?.is_available ? 'bg-emerald-100/80' : 'bg-red-100/80'
                      }`}
                    >
                      {timeSlot?.status || 'Available'}
                    </div>
                  );
                })}
              </React.Fragment>
            ))}
          </div>
        </div>
      </div>
    );
  };

  const renderDayView = () => {
    if (!calendarData || calendarData.calendar.length === 0) return null;

    const day = calendarData.calendar[0];
    const timeSlots = calendarData.time_slots || [];
    
    return (
      <div className="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl border border-gray-200/50 p-6">
        <h3 className="text-lg font-semibold mb-4">
          {new Date(day.date).toLocaleDateString('en-US', { 
            weekday: 'long', 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric' 
          })}
        </h3>
        
        <div className="space-y-2">
          {timeSlots.map((time, index) => {
            const timeSlot = day.time_slots?.find(slot => slot.time === time);
            return (
              <div
                key={index}
                className={`p-3 rounded-lg border ${
                  timeSlot?.is_available ? 'bg-emerald-50/80 border-emerald-200' : 'bg-red-50/80 border-red-200'
                }`}
              >
                <div className="flex justify-between items-center">
                  <span className="font-semibold">{time}</span>
                  <span className={`px-2 py-1 rounded text-xs text-white ${getStatusColor(timeSlot?.status)}`}>
                    {timeSlot?.is_available ? 'Available' : timeSlot?.status || 'Booked'}
                  </span>
                </div>
              </div>
            );
          })}
        </div>
      </div>
    );
  };

  const renderCalendar = () => {
    switch (view) {
      case 'month':
        return renderMonthView();
      case 'week':
        return renderWeekView();
      case 'day':
        return renderDayView();
      default:
        return renderMonthView();
    }
  };

  const navigateDate = (direction) => {
    const newDate = new Date(currentDate);
    if (view === 'month') {
      newDate.setMonth(newDate.getMonth() + direction);
    } else if (view === 'week') {
      newDate.setDate(newDate.getDate() + (direction * 7));
    } else if (view === 'day') {
      newDate.setDate(newDate.getDate() + direction);
    }
    setCurrentDate(newDate);
  };

  if (loading) {
    return (
      <div className="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 flex items-center justify-center">
        <div className="text-center">
          <div className="animate-spin rounded-full h-16 w-16 border-4 border-blue-600 border-t-transparent mx-auto mb-4"></div>
          <p className="text-lg text-gray-600 font-medium">Loading calendar...</p>
        </div>
      </div>
    );
  }

  return (
    <div className="space-y-8">
      {/* Header Section */}
      <div className="bg-gradient-to-br from-blue-600 via-purple-600 to-indigo-700 rounded-2xl p-8 text-white">
        <div className="flex items-center justify-between">
          <div>
            <h1 className="text-3xl font-bold mb-2">Calendar View</h1>
            <p className="text-blue-100 text-lg">Monitor palace availability and bookings</p>
          </div>
          <div className="hidden md:block">
            <div className="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center">
              <svg className="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
            </div>
          </div>
        </div>
      </div>
      
      {/* Controls */}
      <div className="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl border border-gray-200/50 p-6">
        <div className="flex flex-wrap items-center justify-between gap-4">
          <div className="flex items-center space-x-4">
            <select
              value={selectedPalace?.id || ''}
              onChange={(e) => {
                const palace = palaces.find(p => p.id == e.target.value);
                setSelectedPalace(palace);
              }}
              className="px-4 py-2 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
            >
              {palaces.map(palace => (
                <option key={palace.id} value={palace.id}>
                  {palace.name}
                </option>
              ))}
            </select>
            
            <div className="flex space-x-2">
              <button
                onClick={() => setView('month')}
                className={`px-4 py-2 rounded-xl font-semibold transition-all duration-200 ${
                  view === 'month' ? 'bg-gradient-to-r from-blue-600 to-purple-600 text-white shadow-lg' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'
                }`}
              >
                Month
              </button>
              <button
                onClick={() => setView('week')}
                className={`px-4 py-2 rounded-xl font-semibold transition-all duration-200 ${
                  view === 'week' ? 'bg-gradient-to-r from-blue-600 to-purple-600 text-white shadow-lg' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'
                }`}
              >
                Week
              </button>
              <button
                onClick={() => setView('day')}
                className={`px-4 py-2 rounded-xl font-semibold transition-all duration-200 ${
                  view === 'day' ? 'bg-gradient-to-r from-blue-600 to-purple-600 text-white shadow-lg' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'
                }`}
              >
                Day
              </button>
            </div>
          </div>
          
          <div className="flex items-center space-x-4">
            <button
              onClick={() => navigateDate(-1)}
              className="p-2 rounded-xl bg-gray-200 hover:bg-gray-300 transition-colors duration-200"
            >
              ←
            </button>
            <span className="font-semibold text-gray-900">
              {currentDate.toLocaleDateString('en-US', { 
                month: 'long', 
                year: 'numeric',
                ...(view === 'day' && { day: 'numeric' })
              })}
            </span>
            <button
              onClick={() => navigateDate(1)}
              className="p-2 rounded-xl bg-gray-200 hover:bg-gray-300 transition-colors duration-200"
            >
              →
            </button>
          </div>
        </div>
      </div>

      {/* Calendar */}
      {selectedPalace && renderCalendar()}
      
      {/* Summary */}
      {calendarData && (
        <div className="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl border border-gray-200/50 p-6">
          <h3 className="text-xl font-bold text-gray-900 mb-4">Summary</h3>
          <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div className="text-center">
              <div className="text-2xl font-bold text-blue-600">{calendarData.summary.total_days}</div>
              <div className="text-sm text-gray-600">Total Days</div>
            </div>
            <div className="text-center">
              <div className="text-2xl font-bold text-emerald-600">{calendarData.summary.available_days}</div>
              <div className="text-sm text-gray-600">Available Days</div>
            </div>
            <div className="text-center">
              <div className="text-2xl font-bold text-red-600">{calendarData.summary.booked_days}</div>
              <div className="text-sm text-gray-600">Booked Days</div>
            </div>
            <div className="text-center">
              <div className="text-2xl font-bold text-purple-600">{calendarData.summary.total_bookings}</div>
              <div className="text-sm text-gray-600">Total Bookings</div>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};

export default CalendarView; 