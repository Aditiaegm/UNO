import React, { useMemo } from 'react';
import { StyleSheet, Text, View } from 'react-native';

import { UnoPalette } from '@/constants/colors';
import { Radius } from '@/constants/theme';

interface AvailabilityCalendarPreviewProps {
  unavailableDates: string[];
}

interface DaySlot {
  iso: string;
  dayShort: string;
  dayNum: string;
  monthShort: string;
  blocked: boolean;
}

export function AvailabilityCalendarPreview({
  unavailableDates,
}: AvailabilityCalendarPreviewProps) {
  const days = useMemo<DaySlot[]>(() => {
    const blockedSet = new Set(unavailableDates);
    const list: DaySlot[] = [];
    const base = new Date();

    for (let i = 0; i < 14; i++) {
      const date = new Date(base);
      date.setDate(base.getDate() + i);
      const year = date.getFullYear();
      const month = String(date.getMonth() + 1).padStart(2, '0');
      const day = String(date.getDate()).padStart(2, '0');
      const iso = `${year}-${month}-${day}`;

      list.push({
        iso,
        dayShort: date.toLocaleDateString('en-US', { weekday: 'short' }),
        dayNum: String(date.getDate()),
        monthShort: date.toLocaleDateString('en-US', { month: 'short' }),
        blocked: blockedSet.has(iso),
      });
    }

    return list;
  }, [unavailableDates]);

  const blockedCount = days.filter((d) => d.blocked).length;

  return (
    <View style={styles.container}>
      <View style={styles.header}>
        <Text style={styles.title}>Next 14 Days Availability</Text>
        <View style={styles.legendRow}>
          <View style={styles.legendItem}>
            <View style={[styles.legendSwatch, styles.openSwatch]} />
            <Text style={styles.legendText}>Open</Text>
          </View>
          <View style={styles.legendItem}>
            <View style={[styles.legendSwatch, styles.blockedSwatch]} />
            <Text style={styles.legendText}>Booked</Text>
          </View>
        </View>
      </View>

      <View style={styles.grid}>
        {days.map((slot) => (
          <View
            key={slot.iso}
            accessibilityLabel={`${slot.dayShort} ${slot.dayNum} ${slot.monthShort}, ${slot.blocked ? 'Booked' : 'Open'}`}
            style={[styles.dayCell, slot.blocked ? styles.dayBlocked : styles.dayOpen]}>
            <Text style={[styles.dayWeekday, slot.blocked && styles.dayBlockedText]}>
              {slot.dayShort}
            </Text>
            <Text style={[styles.dayNum, slot.blocked && styles.dayBlockedText]}>
              {slot.dayNum}
            </Text>
          </View>
        ))}
      </View>

      <Text style={styles.summaryNote}>
        {blockedCount === 0
          ? 'All next 14 days are currently open for booking requests.'
          : `${blockedCount} day${blockedCount > 1 ? 's' : ''} booked or owner-blocked in the next 14 days.`}
      </Text>
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    backgroundColor: UnoPalette.white,
    borderRadius: Radius.md,
    borderWidth: 1,
    borderColor: UnoPalette.borderLight,
    padding: 14,
    gap: 12,
  },
  header: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    gap: 8,
    flexWrap: 'wrap',
  },
  title: {
    fontSize: 14,
    fontWeight: '800',
    color: UnoPalette.dark,
  },
  legendRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 12,
  },
  legendItem: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 5,
  },
  legendSwatch: {
    width: 10,
    height: 10,
    borderRadius: 3,
    borderWidth: 1,
  },
  openSwatch: {
    backgroundColor: UnoPalette.roseSoft,
    borderColor: UnoPalette.rose,
  },
  blockedSwatch: {
    backgroundColor: UnoPalette.surfaceMuted,
    borderColor: '#C5C4BC',
  },
  legendText: {
    fontSize: 11,
    fontWeight: '600',
    color: UnoPalette.textSecondary,
  },
  grid: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 6,
  },
  dayCell: {
    width: '13%',
    minWidth: 38,
    paddingVertical: 7,
    borderRadius: Radius.xs,
    alignItems: 'center',
    justifyContent: 'center',
    borderWidth: 1,
  },
  dayOpen: {
    backgroundColor: UnoPalette.roseSoft,
    borderColor: UnoPalette.rose,
  },
  dayBlocked: {
    backgroundColor: UnoPalette.surfaceMuted,
    borderColor: UnoPalette.borderLight,
  },
  dayWeekday: {
    fontSize: 10,
    fontWeight: '600',
    color: UnoPalette.textSecondary,
  },
  dayNum: {
    fontSize: 13,
    fontWeight: '800',
    color: UnoPalette.dark,
  },
  dayBlockedText: {
    color: '#A5A49B',
    textDecorationLine: 'line-through',
  },
  summaryNote: {
    fontSize: 12,
    color: UnoPalette.textSecondary,
  },
});
