<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Afficher la liste des réservations
     */
    public function index()
    {
        $bookings = Booking::with('service')->latest()->paginate(10);
        return view('bookings.index', compact('bookings'));
    }

    /**
     * Afficher le formulaire de création
     */
    public function create()
    {
        $services = Service::all();
        return view('bookings.create', compact('services'));
    }

    /**
     * Enregistrer une nouvelle réservation
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required|date_format:H:i',
            'status' => 'nullable|in:pending,confirmed,cancelled',
        ]);

        Booking::create($validated);

        return redirect()->route('bookings.index')
            ->with('success', 'Réservation créée avec succès.');
    }

    /**
     * Afficher une réservation spécifique
     */
    public function show(Booking $booking)
    {
        $booking->load('service');
        return view('bookings.show', compact('booking'));
    }

    /**
     * Afficher le formulaire d'édition
     */
    public function edit(Booking $booking)
    {
        $services = Service::all();
        return view('bookings.edit', compact('booking', 'services'));
    }

    /**
     * Mettre à jour une réservation
     */
    public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
            'status' => 'required|in:pending,confirmed,cancelled',
        ]);

        $booking->update($validated);

        return redirect()->route('bookings.index')
            ->with('success', 'Réservation mise à jour avec succès.');
    }

    /**
     * Supprimer une réservation
     */
    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()->route('bookings.index')
            ->with('success', 'Réservation supprimée avec succès.');
    }
}