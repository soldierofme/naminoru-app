import React from 'react';
import { useNavigate } from 'react-router-dom';
import { Card, CardHeader, CardContent } from '@/components/ui/card';
import { Button } from '@/components/ui/button';

const Dashboard = () => {
  const navigate = useNavigate();

  const handleCalendarNavigation = () => {
    navigate('/calendar');
  };

  return (
    <Card>
      <CardHeader>
        <h1>ダッシュボード</h1>
      </CardHeader>
      <CardContent>
        {/* ダッシュボードの他の機能 */}

        <div className="mt-4">
          <Button onClick={handleCalendarNavigation} className="bg-blue-500 hover:bg-blue-600 text-white">
            カレンダーを開く
          </Button>
        </div>
      </CardContent>
    </Card>
  );
};

export default Dashboard;