import React, { useState, useEffect } from 'react';
import ReactDOM from 'react-dom';
import { Calendar, momentLocalizer } from 'react-big-calendar';
import moment from 'moment';
import 'react-big-calendar/lib/css/react-big-calendar.css';
import axios from 'axios';

// 日本語ロケールの設定
moment.locale('ja');
const localizer = momentLocalizer(moment);

const HealthCalendar = () => {
  const [events, setEvents] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  useEffect(() => {
    fetchHealthData();
  }, []);

  const fetchHealthData = async () => {
    try {
      setLoading(true);
      const response = await axios.get('/api/health-calendar-data');
      setEvents(response.data.map(event => ({
        ...event,
        start: new Date(event.start),
        end: new Date(event.end)
      })));
      setLoading(false);
    } catch (error) {
      console.error('健康データの取得中にエラーが発生しました:', error);
      setError('データの読み込み中にエラーが発生しました。');
      setLoading(false);
    }
  };

  if (loading) {
    return <div>データを読み込んでいます...</div>;
  }

  if (error) {
    return <div>{error}</div>;
  }

  return (
    <div style={{ height: '500px' }}>
      <Calendar
        localizer={localizer}
        events={events}
        startAccessor="start"
        endAccessor="end"
        style={{ height: '100%' }}
        messages={{
          next: "次へ",
          previous: "前へ",
          today: "今日",
          month: "月",
          week: "週",
          day: "日"
        }}
      />
    </div>
  );
};

// DOMにコンポーネントをレンダリング
if (document.getElementById('calendar-app')) {
  ReactDOM.render(<HealthCalendar />, document.getElementById('calendar-app'));
}