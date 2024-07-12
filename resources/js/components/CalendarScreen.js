import React, { useState, useEffect } from 'react';
import { useLocation, useNavigate } from 'react-router-dom';
import FullCalendar from '@fullcalendar/react';
import dayGridPlugin from '@fullcalendar/daygrid';
import { Card, CardHeader, CardContent } from '@/components/ui/card';

const CalendarScreen = () => {
  const location = useLocation();
  const navigate = useNavigate();
  const [events, setEvents] = useState([]);

  useEffect(() => {
    // カレンダーに表示するイベントを取得する
    // (ここでは例として選択した気分を表示)
    const { mood } = location.state || {};
    if (mood) {
      setEvents([{ title: mood, date: new Date().toISOString().slice(0, 10) }]);
    }
  }, [location.state]);

  const handleDateClick = (info) => {
    // 日付をクリックした時の処理
    navigate('/entry', { state: { date: info.dateStr } });
  };

  return (
    <Card>
      <CardHeader>
        <h1>カレンダー</h1>
      </CardHeader>
      <CardContent>
        <FullCalendar
          plugins={[dayGridPlugin]}
          initialView="dayGridMonth"
          dateClick={handleDateClick}
          events={events}
        />
      </CardContent>
    </Card>
  );
};

export default CalendarScreen;